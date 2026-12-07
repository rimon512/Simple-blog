<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    
    public function register(): void
    {
        //
    }

    public function boot()
    {
        view()->composer('*', function ($view) {
            $view->with('user', auth()->user());
        });
    }
}
