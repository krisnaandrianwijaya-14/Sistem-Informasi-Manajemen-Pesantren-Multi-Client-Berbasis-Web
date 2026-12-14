<?php

namespace App\Modules\Platform\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPayment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriptionTransactionController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q', ''));

        $payments = SubscriptionPayment::with(['client', 'plan'])
            ->when($status && in_array($status, ['paid', 'pending', 'expired', 'failed'], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('invoice_number', 'like', "%{$search}%")
                        ->orWhereHas('client', function ($clientQuery) use ($search) {
                            $clientQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('slug', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalRevenue = SubscriptionPayment::where('status', 'paid')->sum('amount');
        $paidCount = SubscriptionPayment::where('status', 'paid')->count();
        $pendingCount = SubscriptionPayment::where('status', 'pending')->count();

        return view('platform::admin.transactions', [
            'payments' => $payments,
            'totalRevenue' => $totalRevenue,
            'paidCount' => $paidCount,
            'pendingCount' => $pendingCount,
            'currentStatus' => $status,
            'search' => $search,
        ]);
    }
}
