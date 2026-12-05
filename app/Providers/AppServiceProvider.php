<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Transaksi;
use App\Policies\TransaksiPolicy;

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
        // Register policies
        \Illuminate\Support\Facades\Gate::policy(Transaksi::class, TransaksiPolicy::class);
    }
}
