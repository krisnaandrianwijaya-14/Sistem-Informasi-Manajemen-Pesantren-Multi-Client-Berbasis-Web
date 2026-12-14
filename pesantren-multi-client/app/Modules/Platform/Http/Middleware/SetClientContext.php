<?php

namespace App\Modules\Platform\Http\Middleware;

use App\Models\Client;
use App\Modules\Platform\Support\ClientContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SetClientContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $slug = $request->route('client');

        if ($slug) {
            $client = $slug instanceof Client
                ? $slug
                : Client::where('slug', $slug)->firstOrFail();

            if (! in_array($client->status, ['active', 'trial'], true)) {
                abort(403, 'Akses pesantren belum aktif atau masa langganan telah berakhir.');
            }

            /** @var \App\Models\User|null $user */
            $user = Auth::user();

            if (! $user || ! $user->hasAccessToClient($client->id)) {
                abort(403, 'Akses ditolak ke pesantren ini.');
            }

            app(ClientContext::class)->set($client);
            app()->instance('current_client_id', $client->id);
            session(['client_id' => $client->id]);
        }

        return $next($request);
    }
}
