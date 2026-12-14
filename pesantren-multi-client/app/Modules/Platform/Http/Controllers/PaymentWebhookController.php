<?php

namespace App\Modules\Platform\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPayment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PaymentWebhookController extends Controller
{
    public function handleXendit(Request $request): JsonResponse
    {
        $expectedToken = (string) config('services.xendit.webhook_token');
        $receivedToken = (string) $request->header('x-callback-token', '');

        if ($expectedToken === '' || ! hash_equals($expectedToken, $receivedToken)) {
            return response()->json(['message' => 'Invalid callback token'], 403);
        }

        $payload = $request->all();
        $externalId = (string) ($payload['external_id'] ?? '');
        $status = strtoupper((string) ($payload['status'] ?? ''));

        $payment = SubscriptionPayment::where('invoice_number', $externalId)->first();

        if (! $payment) {
            return response()->json(['message' => 'Invoice not found'], 404);
        }

        if (in_array($status, ['PAID', 'SETTLED'], true)) {
            BillingController::markPaymentAsPaid($payment, $payload);
            $this->logWebhookAudit($payment, 'payment_settled', "Pembayaran invoice {$payment->invoice_number} lunas via Xendit");
        } elseif ($status === 'EXPIRED' && $payment->status !== 'paid') {
            $payment->update([
                'status' => 'expired',
                'gateway_payload' => $payload,
            ]);
        }

        return response()->json(['message' => 'OK']);
    }

    protected function logWebhookAudit(SubscriptionPayment $payment, string $action, string $description): void
    {
        if (! Schema::hasTable('audit_logs')) {
            return;
        }

        $columns = Schema::getColumnListing('audit_logs');
        $data = [];

        if (in_array('client_id', $columns, true)) {
            $data['client_id'] = $payment->client_id;
        }
        if (in_array('action', $columns, true)) {
            $data['action'] = $action;
        }
        if (in_array('description', $columns, true)) {
            $data['description'] = $description;
        }
        if (in_array('ip_address', $columns, true)) {
            $data['ip_address'] = request()->ip();
        }
        if (in_array('created_at', $columns, true)) {
            $data['created_at'] = now();
        }
        if (in_array('updated_at', $columns, true)) {
            $data['updated_at'] = now();
        }

        DB::table('audit_logs')->insert($data);
    }
}
