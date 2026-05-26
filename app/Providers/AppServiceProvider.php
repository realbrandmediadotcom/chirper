<?php

namespace App\Providers;

use App\Models\User;
use App\Models\BannedWord;
use App\Models\Chirp;
use App\Policies\UserPolicy;
use App\Policies\BannedWordPolicy;
use App\Policies\ChirpPolicy;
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
        // Register User Policy.
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(BannedWord::class, BannedWordPolicy::class);
        Gate::policy(Chirp::class, ChirpPolicy::class);
    }
}
