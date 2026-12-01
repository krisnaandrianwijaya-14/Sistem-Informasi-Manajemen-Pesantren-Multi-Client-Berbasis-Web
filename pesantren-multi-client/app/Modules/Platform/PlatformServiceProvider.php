<?php

namespace App\Modules\Platform;

use App\Modules\ModuleServiceProvider;
use App\Modules\Platform\Support\ClientContext;

class PlatformServiceProvider extends ModuleServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ClientContext::class, fn () => new ClientContext());
    }

    protected function moduleAlias(): string
    {
        return 'platform';
    }
}
