<?php

namespace App\Providers;

use App\Models\Admin;
use App\Support\AdminSidebarNotifications;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(AdminSidebarNotifications::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::define('akses-daftar-admin', function ($user) {
            return $user->peran === 'admin_ult';
        });

        View::composer('adminlte::partials.sidebar', function ($view): void {
            $admin = auth('admin')->user();

            if (! $admin instanceof Admin
                || ! in_array($admin->peran, ['admin_ult', 'admin_unit'], true)) {
                return;
            }

            $view->with(
                'sidebarNotificationCounts',
                app(AdminSidebarNotifications::class)->countsFor($admin)
            );
        });
    }
}
