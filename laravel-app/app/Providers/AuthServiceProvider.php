<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();
        foreach (['create-orders'=>['Sales','Administrator'], 'edit-orders'=>['Sales','Administrator'], 'workflow'=>['Warehouse','Route'], 'upload-evidence'=>['Route']] as $ability => $roles) {
            Gate::define($ability, function ($user) use ($roles) {
                return $user->is_active && $user->role && in_array($user->role->name, $roles);
            });
        }
        Gate::define('staff', function ($user) { return $user->is_active && $user->role && in_array($user->role->name, ['Administrator','Sales','Purchasing','Warehouse','Route']); });

        Gate::define('manage-users', function ($user) {
            return $user->role && $user->role->name === 'Administrator';
        });
    }
}
