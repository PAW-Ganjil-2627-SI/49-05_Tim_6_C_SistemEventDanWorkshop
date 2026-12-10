<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Izinkan admin & panitia kelola/tambah/edit speaker
        Gate::define('kelola-speaker', function (User $user): bool {
            return $user->hasRole('admin') || $user->hasRole('panitia');
        });

        // Khusus admin saja yang boleh hapus speaker
        Gate::define('hapus-speaker', function (User $user): bool {
            return $user->hasRole('admin');
        });

        Gate::define('hapus-tiket', function (User $user): bool {
            return $user->hasRole('admin');
        });

        Gate::define('manage-pendaftaran', function (User $user): bool {
            return $user->hasRole('admin');
        });
    }
}