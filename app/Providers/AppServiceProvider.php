<?php

namespace App\Providers;

use App\Services\CategoryService;
use App\Repositories\ProductRepository;
use Illuminate\Support\ServiceProvider;
use App\Interfaces\CategoryServiceInterface;
use App\Interfaces\ProductRepositoryInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
            $this->app->bind(ProductRepositoryInterface::class, ProductRepository::class);
    $this->app->bind(CategoryServiceInterface::class, CategoryService::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
