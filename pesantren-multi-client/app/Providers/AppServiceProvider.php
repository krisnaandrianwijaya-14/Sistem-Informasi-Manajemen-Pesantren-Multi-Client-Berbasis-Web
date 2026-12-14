<?php

namespace App\Providers;

use App\Contracts\TenantContext;
use App\Modules\Platform\Support\ClientContext;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(ClientContext::class);

        $this->app->bind(TenantContext::class, function ($app) {
            return new class($app->make(ClientContext::class)) implements TenantContext {
                public function __construct(
                    private ClientContext $context
                ) {}

                public function id(): int
                {
                    $contextId = method_exists($this->context, 'id')
                        ? $this->context->id()
                        : ($this->context->client?->id ?? null);

                    if ($contextId) {
                        return (int) $contextId;
                    }

                    $user = auth()->user();
                    if ($user) {
                        return (int) ($user->tenant_id ?? $user->clients()->value('clients.id') ?? 1);
                    }

                    return 1;
                }
            };
        });
    }

    public function boot(): void
    {
        require_once app_path('Support/helpers.php');
        $this->configureDefaults();
    }

    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
