<?php

namespace App\Providers;

use App\Models\Spd;
use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        //
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        Gate::define('manage-spd', fn ($user) => $user->canCreateSpd());

        Gate::define('view-spd', function ($user, spd $spd) {
            if ($user->role >= User::ROLE_CHIEF_ENGINEER) {
                return true;
            }

            // engineer cuma bisa liat SPD dia sendiri
            return (int)$spd->user_id === (int)$user->id;
        });
    }
}
