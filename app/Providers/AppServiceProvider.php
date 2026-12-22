<?php

namespace App\Providers;

use App\Models\Lookup;
use App\Models\Reward;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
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
        Schema::defaultStringLength(191);

        View::composer('*', function ($view) {
            // ✅ Total Wallet
            $totalWallet = auth()->check()
                ? Reward::where('user_id', auth()->id())->sum('amount')
                : 0;

            // ✅ Lookups (available globally)
            $lookups = Lookup::all()->map(function ($lookup) {
                return [
                    'city_name'   => $lookup->city_name,
                    'city_code'   => $lookup->city_code,
                    'lookup_url'  => $lookup->lookup_url,
                    'button_text' => $lookup->button_text,
                    'tips'        => json_decode($lookup->tips ?? '[]', true) ?? [],
                ];
            });

            // ✅ Share both with all views
            $view->with([
                'totalWallet' => $totalWallet,
                'lookups'     => $lookups,
            ]);
        });
    }
}
