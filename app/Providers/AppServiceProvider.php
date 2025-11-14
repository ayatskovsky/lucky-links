<?php

namespace App\Providers;

use App\Repositories\LuckyHistory\LuckyHistoryRepository;
use App\Repositories\LuckyHistory\LuckyHistoryRepositoryInterface;
use App\Repositories\LuckyLink\LuckyLinkRepository;
use App\Repositories\LuckyLink\LuckyLinkRepositoryInterface;
use App\Repositories\User\UserRepository;
use App\Repositories\User\UserRepositoryInterface;
use App\Services\LuckyHistory\LuckyHistoryService;
use App\Services\LuckyHistory\LuckyHistoryServiceInterface;
use App\Services\LuckyLink\LinkDispatcher;
use App\Services\LuckyLink\LuckyLinkService;
use App\Services\LuckyLink\LuckyLinkServiceInterface;
use App\Services\UserRegistration\UserRegistrationService;
use App\Services\UserRegistration\UserRegistrationServiceInterface;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Repositories
        $this->app->bind(
            LuckyLinkRepositoryInterface::class,
            LuckyLinkRepository::class
        );
        $this->app->bind(
            LuckyHistoryRepositoryInterface::class,
            LuckyHistoryRepository::class
        );
        $this->app->bind(
            UserRepositoryInterface::class,
            UserRepository::class
        );

        // Services
        $this->app->bind(
            LuckyLinkServiceInterface::class,
            LuckyLinkService::class
        );
        $this->app->bind(
            LuckyHistoryServiceInterface::class,
            LuckyHistoryService::class
        );
        $this->app->bind(
            UserRegistrationServiceInterface::class,
            UserRegistrationService::class
        );
        $this->app->singleton(LinkDispatcher::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
