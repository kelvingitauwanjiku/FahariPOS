<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\Permission;
use App\Models\Setting;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Define gates
        Permission::pluck('slug')->each(function ($slug) {
            Gate::define($slug, function ($user) use ($slug) {
                if ($user->is_admin || ($user->role && $user->role->slug === 'super-admin')) {
                    return true;
                }
                return $user->hasPermission($slug);
            });
        });

        // Share global settings with all views
        View::share('setting', Setting::first());

        // Share current user's permissions for sidebar
        View::composer('*', function ($view) {
            $user = Auth::user();
            $permissions = $user ? $user->role->permissions->pluck('slug')->toArray() : [];
            $view->with('userPermissions', $permissions);
        });
    }
}
