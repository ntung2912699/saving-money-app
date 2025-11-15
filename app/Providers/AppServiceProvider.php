<?php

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
            \App\Repositories\Contracts\UserInfoRepositoryInterface::class,
            \App\Repositories\Eloquent\UserInfoRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\BankAccountRepositoryInterface::class,
            \App\Repositories\Eloquent\BankAccountRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\TransactionRepositoryInterface::class,
            \App\Repositories\Eloquent\TransactionRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\SavingGoalRepositoryInterface::class,
            \App\Repositories\Eloquent\SavingGoalRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\DailySavingPlanRepositoryInterface::class,
            \App\Repositories\Eloquent\DailySavingPlanRepository::class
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
