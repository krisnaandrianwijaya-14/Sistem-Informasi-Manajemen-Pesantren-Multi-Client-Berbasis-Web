<?php

namespace App\Modules\Platform\Http\Middleware;

use App\Models\Client;
use App\Models\Role;
use App\Modules\Platform\Support\ClientContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Carbon;

class SetClientContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $clientParam = $request->route('client');

        if ($clientParam) {
            $client = $clientParam instanceof Client
                ? $clientParam
                : Client::where('slug', $clientParam)->firstOrFail();

            if (in_array($client->status, ['pending', 'rejected'], true)) {
                abort(404);
            }

            /** @var \App\Models\User|null $user */
            $user = Auth::user();

            if (! $user || ! $user->hasAccessToClient($client->id)) {
                $this->logUnauthorizedAccess($request, $client, $user?->id);
                abort(403, 'Akses ditolak ke pesantren ini.');
            }

            app(ClientContext::class)->set($client);

            $trialEndsAt = $client->trial_ends_at ? Carbon::parse($client->trial_ends_at) : null;
            $subscriptionEndsAt = $client->subscription_ends_at ? Carbon::parse($client->subscription_ends_at) : null;

            if ($client->status === 'trial' && $client->trial_ends_at?->isPast()) {
                $client->update(['status' => 'expired']);
            } elseif ($client->status === 'active' && $client->subscription_ends_at?->isPast()) {
                $client->update(['status' => 'expired']);
            }

            if ($client->status === 'expired') {
                $role = $user->roleForClient($client);

                if ($role === Role::ADMIN_PESANTREN) {
                    if (! $request->routeIs('client.billing*')) {
                        return redirect()->route('client.billing', ['client' => $client->slug]);
                    }
                } elseif (! $request->routeIs('client.suspended')) {
                    return redirect()->route('client.suspended', ['client' => $client->slug]);
                }
            }
        }

        return $next($request);
    }

    protected function logUnauthorizedAccess(Request $request, Client $client, ?int $userId): void
    {
        if (! Schema::hasTable('audit_logs')) {
            return;
        }

        $columns = Schema::getColumnListing('audit_logs');
        $payload = [];

        if (in_array('user_id', $columns, true)) {
            $payload['user_id'] = $userId;
        }

        if (in_array('client_id', $columns, true)) {
            $payload['client_id'] = $client->id;
        }

        if (in_array('action', $columns, true)) {
            $payload['action'] = 'unauthorized_tenant_access';
        } elseif (in_array('event', $columns, true)) {
            $payload['event'] = 'unauthorized_tenant_access';
        }

        $message = "Percobaan akses lintas tenant ditolak ke {$client->name} ({$client->slug}) pada URL {$request->path()}";

        foreach (['description', 'details', 'message'] as $textCol) {
            if (in_array($textCol, $columns, true)) {
                $payload[$textCol] = $message;
                break;
            }
        }

        if (in_array('ip_address', $columns, true)) {
            $payload['ip_address'] = $request->ip();
        }

        if (in_array('user_agent', $columns, true)) {
            $payload['user_agent'] = $request->userAgent();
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
