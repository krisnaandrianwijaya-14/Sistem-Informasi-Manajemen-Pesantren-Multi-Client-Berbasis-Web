<?php

namespace App\Modules\Platform\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\SubscriptionPayment;
use App\Models\SubscriptionPlan;
use App\Modules\Platform\Support\ClientContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function index(): View
    {
        $client = app(ClientContext::class)->get();

        /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_unless(in_array($user->roleForClient($client), [Role::ADMIN_PESANTREN, 'client_admin', 'admin'], true), 403);

        $plans = SubscriptionPlan::where('is_active', true)
            ->orderBy('duration_days')
            ->get();

        $payments = SubscriptionPayment::with('plan')
            ->where('client_id', $client->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('platform::tenant.billing', [
            'client' => $client,
            'plans' => $plans,
            'payments' => $payments,
        ]);
    }

public function checkout(string $clientSlug, SubscriptionPlan $plan): RedirectResponse
    {
        $client = app(ClientContext::class)->get();

        /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_unless(in_array($user->roleForClient($client), [Role::ADMIN_PESANTREN, 'client_admin', 'admin'], true), 403);
        abort_unless($plan->is_active, 404);

        $secretKey = config('services.xendit.secret_key');
        if (empty($secretKey)) {
            return back()->with('error', 'Konfigurasi XENDIT_SECRET_KEY di file .env belum diisi.');
        }

        $invoiceNumber = 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));

        $payment = SubscriptionPayment::create([
            'client_id' => $client->id,
            'subscription_plan_id' => $plan->id,
            'invoice_number' => $invoiceNumber,
            'amount' => $plan->price,
            'status' => 'pending',
            'payment_gateway' => 'xendit',
            'expired_at' => now()->addHours(24),
        ]);

        $response = Http::withBasicAuth($secretKey, '')
            ->acceptJson()
            ->post('https://api.xendit.co/v2/invoices', [
                'external_id' => $payment->invoice_number,
                'amount' => (int) $payment->amount,
                'description' => "Langganan {$plan->name} - {$client->name}",
                'payer_email' => $client->pic_email ?? $user->email,
                'currency' => 'IDR',
                'success_redirect_url' => route('client.billing', ['client' => $client->slug]),
                'failure_redirect_url' => route('client.billing', ['client' => $client->slug]),
            ]);

        if ($response->failed()) {
            $payment->update([
                'status' => 'failed',
                'gateway_payload' => $response->json(),
            ]);

            return back()->with('error', 'Gagal membuat invoice Xendit: ' . ($response->json('message') ?? 'Periksa XENDIT_SECRET_KEY Anda.'));
        }

        $data = $response->json();

        $payment->update([
            'snap_token' => $data['id'] ?? null,
            'payment_url' => $data['invoice_url'] ?? null,
            'gateway_payload' => $data,
        ]);

        if (! empty($data['invoice_url'])) {
            return redirect()->away($data['invoice_url']);
        }

        return back()->with('success', 'Invoice ' . $payment->invoice_number . ' berhasil dibuat.');
    }

public function syncStatus(string $clientSlug, SubscriptionPayment $payment): RedirectResponse
    {
        $client = app(ClientContext::class)->get();

        /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_unless(in_array($user->roleForClient($client), [Role::ADMIN_PESANTREN, 'client_admin', 'admin'], true), 403);
        abort_unless($payment->client_id === $client->id, 404);

        if ($payment->status === 'paid') {
            return back()->with('success', 'Invoice ' . $payment->invoice_number . ' sudah lunas.');
        }

        $secretKey = config('services.xendit.secret_key');
        $response = Http::withBasicAuth($secretKey, '')
            ->acceptJson()
            ->get("https://api.xendit.co/v2/invoices/{$payment->snap_token}");

        if ($response->failed()) {
            return back()->with('error', 'Gagal memeriksa status invoice ' . $payment->invoice_number . '.');
        }

        $payload = $response->json();
        $status = strtoupper((string) ($payload['status'] ?? ''));

        if (in_array($status, ['PAID', 'SETTLED'], true)) {
            self::markPaymentAsPaid($payment, $payload);

            return back()->with('success', 'Pembayaran terkonfirmasi lunas! Masa aktif pesantren telah diperpanjang.');
        }

        if ($status === 'EXPIRED') {
            $payment->update(['status' => 'expired', 'gateway_payload' => $payload]);

            return back()->with('error', 'Invoice ' . $payment->invoice_number . ' telah kedaluwarsa.');
        }

        return back()->with('info', 'Status invoice di Xendit saat ini: ' . $status);
    }

    public static function markPaymentAsPaid(SubscriptionPayment $payment, array $payload = []): void
    {
        DB::transaction(function () use ($payment, $payload) {
            $lockedPayment = SubscriptionPayment::with(['client', 'plan'])
                ->lockForUpdate()
                ->find($payment->id);

            if (! $lockedPayment || $lockedPayment->status === 'paid') {
                return;
            }

            $lockedPayment->update([
                'status' => 'paid',
                'payment_method' => $payload['payment_method'] ?? $lockedPayment->payment_method,
                'gateway_payload' => ! empty($payload) ? $payload : $lockedPayment->gateway_payload,
                'paid_at' => now(),
            ]);

            $client = $lockedPayment->client;
            $durationDays = $lockedPayment->plan?->duration_days ?? 30;

            $currentExpiry = $client->subscription_ends_at
                ? Carbon::parse($client->subscription_ends_at)
                : null;

            $baseDate = ($client->status === 'active' && $currentExpiry && $currentExpiry->isFuture())
                ? $currentExpiry
                : now();

            $client->update([
                'status' => 'active',
                'trial_ends_at' => null,
                'subscription_ends_at' => $baseDate->copy()->addDays($durationDays),
            ]);
        });
    }
}
