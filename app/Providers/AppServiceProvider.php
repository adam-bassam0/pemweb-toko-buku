<?php

namespace App\Providers;

use App\Models\Kategori;
use App\Services\CartService;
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
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['partials.navbar', 'partials.footer'], function ($view): void {
            $view->with([
                'navKategori' => Kategori::query()->orderBy('nama')->get(['id', 'nama', 'slug']),
                'jumlahCart' => app(CartService::class)->count(),
            ]);
        });
    }
}
