<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Models\Interfaces\UserRepositoryInterface::class,
            \App\Models\Repositories\UserRepository::class
        );

        $this->app->bind(
            \App\Models\Interfaces\LoanDetailRepositoryInterface::class,
            \App\Models\Repositories\LoanDetailRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
