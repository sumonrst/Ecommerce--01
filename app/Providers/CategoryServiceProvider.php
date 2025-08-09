<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Category;
use Illuminate\Support\Facades\View;

class CategoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        view()->composer('*', function ($view){
            $categories = Category::all();
            $view->with('categories', $categories);
        });

        view()->composer('frontend.partials.blog-single', function ($view) {
            $limitedCategories = Category::withCount('posts')->limit(5)->get();
            //$limitedCategories = Category::limit(5)->get();
            $view->with('limitedCategories', $limitedCategories); // override global
        });
    }
}
