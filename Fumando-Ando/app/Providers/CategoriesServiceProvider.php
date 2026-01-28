<?php

namespace App\Providers;
use App\Models\Category;

use Illuminate\Support\ServiceProvider;
use App\Http\Middleware\Admin;

class CategoriesServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        
        view()->composer('layouts.master', function ($view) {
            try{
                if (Admin::isAdmin()) {
                    $categories = Category::all();
                } else {
                    $categories = Category::where('name', '!=', 'Unclassified')->get();
                }
            }catch(\Exception $e){
                $categories = Category::where('name', '!=', 'Unclassified')->get();
            }
            $view->with('categories', $categories);
        });
    }
}
