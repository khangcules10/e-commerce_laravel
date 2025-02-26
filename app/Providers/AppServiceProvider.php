<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\User;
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
        // view()->composer('fe.index', function($view) 
        view()->composer('*', function($view) {
        $carts = Cart::where('user_id', auth('web')->id())->get();
        $categories = Category::orderBy('name', 'ASC')->where('status', 1)->get();
        $view->with(compact('categories', 'carts'));
        });
    }
}
