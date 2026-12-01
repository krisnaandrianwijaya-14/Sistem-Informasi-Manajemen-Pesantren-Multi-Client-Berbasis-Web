<?php

namespace App\Modules;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use ReflectionClass;

abstract class ModuleServiceProvider extends ServiceProvider
{
    abstract protected function moduleAlias(): string;

    public function boot(): void
    {
        $path = $this->modulePath();

        // 1. Daftarkan view (contoh: view('platform::tenant.dashboard'))
        if (is_dir($path . '/resources/views')) {
            $this->loadViewsFrom($path . '/resources/views', $this->moduleAlias());
        }

        // 2. Daftarkan anonymous Blade component (contoh: <x-platform::layouts.tenant>)
        if (is_dir($path . '/resources/views/components')) {
            Blade::anonymousComponentPath(
                path: $path . '/resources/views/components',
                prefix: $this->moduleAlias(),
            );
        }

        // 3. Daftarkan Livewire
        if (is_dir($path . '/resources/views/livewire')) {
            Livewire::addNamespace(
                namespace: $this->moduleAlias(),
                viewPath: $path . '/resources/views/livewire',
            );
        }

        // 4. Daftarkan route
        foreach (glob($path . '/routes/*.php') ?: [] as $routeFile) {
            $this->loadRoutesFrom($routeFile);
        }
    }

    protected function modulePath(): string
    {
        return dirname((new ReflectionClass($this))->getFileName());
    }
}
