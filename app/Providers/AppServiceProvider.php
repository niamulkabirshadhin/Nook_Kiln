<?php

namespace App\Providers;

use App\Support\Cart;
use App\Support\Money;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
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
        Paginator::defaultView('pagination');

        // @money($cents) prints a price like $24.00
        Blade::directive('money', function ($expression) {
            return "<?php echo e(".Money::class."::format((int) ({$expression}))); ?>";
        });

        // The header shows how many items are in the cart on every page.
        View::composer('layouts.app', function ($view) {
            $view->with('cartCount', (new Cart(app('session.store')))->count());
        });
    }
}
