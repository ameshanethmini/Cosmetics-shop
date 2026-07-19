<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (Schema::hasTable('categories')) {
            View::share('menuCategories', Category::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get());
        } else {
            View::share('menuCategories', collect());
        }
    }
}
