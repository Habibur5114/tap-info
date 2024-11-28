<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Session;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        // if(Session::get('fields')){
        //     if('current route' != 'card_create'){
        //         // delete
        //     }
        // }
        $setting = getSetting();
        Paginator::useBootstrap();
        view()->share('setting', $setting);

    }
}
