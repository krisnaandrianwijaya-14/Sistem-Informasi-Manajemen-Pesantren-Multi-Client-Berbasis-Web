<?php

namespace App\Modules\Dormitory;

use App\Http\Middleware\EnsureRole;
use App\Models\LeaveRequest;
use App\Models\Room;
use App\Models\StudentCard;
use App\Models\Wallet;
use App\Modules\Dormitory\Roles\Admin\Policies\RoomPolicy;
use App\Modules\Dormitory\Roles\Kamtib\Policies\LeaveRequestPolicy;
use App\Modules\Dormitory\Roles\Kamtib\Policies\StudentCardPolicy;
use App\Modules\Dormitory\Roles\WaliSantri\Policies\StudentGuardianPolicy;
use App\Modules\Dormitory\Roles\WaliSantri\Policies\WalletPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class DormitoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('view-santri', [StudentGuardianPolicy::class, 'view']);
        Gate::policy(Room::class, RoomPolicy::class);
        Gate::policy(LeaveRequest::class, LeaveRequestPolicy::class);
        Gate::policy(StudentCard::class, StudentCardPolicy::class);
        Gate::policy(Wallet::class, WalletPolicy::class);
        Livewire::addPersistentMiddleware([EnsureRole::class]);
        $this->loadViewsFrom(__DIR__.'/Roles', 'dormitory');
    }
}
