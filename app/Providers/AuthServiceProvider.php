<?php

declare(strict_types=1);

namespace App\Providers;

use App\Constants\Role;
use App\Models\Automobiles;
use App\Models\Property;
use App\Models\User;
use App\Policies\AutomobilePolicy;
use App\Policies\PropertyPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Property::class => PropertyPolicy::class,
        Automobiles::class => AutomobilePolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Admin Access Gate
        Gate::define('admin-access', function (User $user) {
            return $user->isAdmin();
        });

        // Agent Access Gate
        Gate::define('agent-access', function (User $user) {
            return $user->isAdmin() || $user->isAgent();
        });

        // Seller Access Gate (Agent or Private Seller)
        Gate::define('seller-access', function (User $user) {
            return $user->isAdmin() || $user->hasRole(Role::AGENT, Role::SELLER);
        });
    }
}
