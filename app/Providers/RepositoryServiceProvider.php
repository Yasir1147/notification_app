<?php

namespace App\Providers;

use App\Contracts\BillingRepository;
use App\Contracts\SettingRepository;
use App\Contracts\ShopRepository;
use App\Repositories\BillingRepositoryEloquent;
use App\Repositories\SettingRepositoryEloquent;
use App\Repositories\ShopRepositoryEloquent;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }

    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->bind(ShopRepository::class, ShopRepositoryEloquent::class);
        $this->app->bind(SettingRepository::class, SettingRepositoryEloquent::class);
        $this->app->bind(BillingRepository::class, BillingRepositoryEloquent::class);
        $this->app->bind(\App\Contracts\AllRepository::class, \App\Repositories\AllRepositoryEloquent::class);
        $this->app->bind(\App\Contracts\CarRepository::class, \App\Repositories\CarRepositoryEloquent::class);
        $this->app->bind(\App\Contracts\ViewRepository::class, \App\Repositories\ViewRepositoryEloquent::class);
        $this->app->bind(\App\Contracts\ImpressionRepository::class, \App\Repositories\ImpressionRepositoryEloquent::class);
        //:end-bindings:
    }
}
