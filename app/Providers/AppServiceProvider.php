<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('etudiant', fn($user) => $user->role === 'etudiant');
        Gate::define('professeur', fn($user) => $user->role === 'professeur');
        Gate::define('admin', fn($user) => $user->role === 'admin');
    }
}