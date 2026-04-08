<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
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
     * Share navigation data and Bootstrap pagination with Blade views.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('*', function ($view): void {
            $view->with(
                'navCategories',
                Schema::hasTable('categories')
                    ? Category::orderBy('name')->take(6)->get()
                    : collect()
            );

            $view->with(
                'navCartCount',
                auth()->check() && Schema::hasTable('cart_items')
                    ? auth()->user()->cartItems()->count()
                    : 0
            );
        });
    }
}
