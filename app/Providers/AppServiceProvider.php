<?php

namespace App\Providers;
<<<<<<< HEAD

=======
use Illuminate\Support\Facades\Route;
>>>>>>> bc49528e9d5915282c7da24b1313f9c67990e63f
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
<<<<<<< HEAD
        //
=======
        Route::pattern('id', '[0-9]+');
        Route::pattern('cantidad', '[0,9]+');
>>>>>>> bc49528e9d5915282c7da24b1313f9c67990e63f
    }
}
