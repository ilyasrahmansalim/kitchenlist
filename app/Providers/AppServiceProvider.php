<?php

namespace App\Providers;

use App\Models\Cart;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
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
        // Aman untuk MariaDB/MySQL lama di shared hosting.
        Schema::defaultStringLength(191);

        // Paginasi bergaya CSS murni (bukan Tailwind).
        Paginator::defaultView('vendor.pagination.kitchenlist');
        Paginator::defaultSimpleView('vendor.pagination.kitchenlist');

        // Hindari mixed content di hosting.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // @rupiah($angka) -> Rp 12.500
        Blade::directive('rupiah', fn ($expr) => "<?php echo 'Rp ' . number_format((int) ({$expr}), 0, ',', '.'); ?>");

        // Jumlah item keranjang untuk badge navbar.
        View::composer('layouts.app', function ($view) {
            $count = auth()->check() ? Cart::where('user_id', auth()->id())->count() : 0;
            $view->with('cartCount', $count);
        });
    }
}
