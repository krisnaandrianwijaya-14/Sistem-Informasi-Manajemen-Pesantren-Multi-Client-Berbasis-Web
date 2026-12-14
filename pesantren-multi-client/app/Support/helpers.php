<?php

use Illuminate\Support\Facades\Route;

if (! function_exists('client_route')) {
    function client_route(string $name, mixed $parameters = [], bool $absolute = true): string
    {
        $params = is_array($parameters) ? $parameters : ['id' => $parameters];

        if (! isset($params['client'])) {
            $routeClient = request()->route('client');
            $params['client'] = is_object($routeClient)
                ? ($routeClient->slug ?? 'demo')
                : ($routeClient ?? auth()->user()?->defaultClientSlug() ?? 'demo');
        }

        $candidates = [
            $name,
            preg_replace('/^client\.admin\./', 'client.', $name),
        ];

        foreach (array_unique($candidates) as $candidate) {
            if ($candidate && Route::has($candidate)) {
                return route($candidate, $params, $absolute);
            }
        }

        return '#';
    }
}