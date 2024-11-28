<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Request;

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
        // dd(Session::all());
        // dd($this->app->request->path());
        // $currentUrl = $this->app->request->path();

        // // Check if the session has the required keys
        // if (Session::has(['card', 'card_info', 'selected_color', 'fields'])) {
        //     if ($currentUrl !== 'user/card/create') {
        //         Session::forget(['card', 'card_info', 'selected_color', 'fields']);
        //     }
        // }
        $setting = getSetting();
        Paginator::useBootstrap();
        view()->share('setting', $setting);

    }
}
