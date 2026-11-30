<?php

namespace App\Http\Middleware;

use App\Models\Client;
use App\Support\ClientContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

final class SetClientContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $client = $request->route('client');

        if (! $client instanceof Client) {
            $slug = is_object($client) && method_exists($client, 'getRouteKey')
                ? (string) $client->getRouteKey()
                : (string) $client;

            if ($slug !== '') {
                $client = Cache::remember("client_ctx_slug_{$slug}", 300, function () use ($slug) {
                    return Client::query()->where('slug', $slug)->first();
                });
            }
        }

        if ($client instanceof Client) {
            $context = app(ClientContext::class);
            $context->set($client);

            try {
                return $next($request);
            } finally {
                $context->clear();
            }
        }

        Log::warning('SetClientContext: client tidak ketemu, lanjut tanpa context');
        return $next($request);
    }
}