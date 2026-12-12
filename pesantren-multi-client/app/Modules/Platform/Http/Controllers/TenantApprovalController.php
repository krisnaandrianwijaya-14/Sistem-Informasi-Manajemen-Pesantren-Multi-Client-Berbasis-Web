<?php

namespace App\Modules\Platform\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Mail\TenantApprovedMail;
use App\Mail\TenantRejectedMail;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class TenantApprovalController extends Controller
{
    public function index(): View
    {
        $pendingClients = Client::where('status', 'pending')->latest()->get();
        $processedClients = Client::whereIn('status', ['trial', 'active', 'expired', 'rejected'])
            ->latest()
            ->limit(20)
            ->get();

        return view('platform::admin.registrations', [
            'pendingClients' => $pendingClients,
            'processedClients' => $processedClients,
        ]);
    }

    public function approve(Client $client): RedirectResponse
    {
        $client->update([
            'status' => 'trial',
            'trial_ends_at' => now()->addDays(14),
            'rejection_reason' => null,
        ]);

        $this->recordAudit($client, 'approve_tenant', "Menyetujui pendaftaran {$client->name} (Trial 14 hari)");

        if ($client->pic_email) {
            try {
                Mail::to($client->pic_email)->send(new TenantApprovedMail($client));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return back()->with('success', "Pendaftaran {$client->name} disetujui. Status berubah menjadi Trial 14 hari.");
    }

    public function reject(Request $request, Client $client): RedirectResponse
    {
        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $client->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        $this->recordAudit($client, 'reject_tenant', "Menolak pendaftaran {$client->name}: {$validated['rejection_reason']}");

        if ($client->pic_email) {
            try {
                Mail::to($client->pic_email)->send(new TenantRejectedMail($client));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return back()->with('success', "Pendaftaran {$client->name} telah ditolak.");
    }

    protected function recordAudit(Client $client, string $action, string $description): void
    {
        if (! Schema::hasTable('audit_logs')) {
            return;
        }

        $columns = Schema::getColumnListing('audit_logs');
        $payload = [];

        if (in_array('user_id', $columns, true)) {
            $payload['user_id'] = Auth::id();
        }
        if (in_array('client_id', $columns, true)) {
            $payload['client_id'] = $client->id;
        }
        if (in_array('action', $columns, true)) {
            $payload['action'] = $action;
        }
        if (in_array('description', $columns, true)) {
            $payload['description'] = $description;
        }
        if (in_array('ip_address', $columns, true)) {
            $payload['ip_address'] = request()->ip();
        }
        if (in_array('created_at', $columns, true)) {
            $payload['created_at'] = now();
        }
        if (in_array('updated_at', $columns, true)) {
            $payload['updated_at'] = now();
        }

        DB::table('audit_logs')->insert($payload);
    }
}
