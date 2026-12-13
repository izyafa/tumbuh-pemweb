<?php

namespace App\Providers;

use App\Models\Child;
use Carbon\Carbon;
use Illuminate\Support\Carbon as IlluminateCarbon;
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
        $locale = config('app.locale', 'id');

        Carbon::setLocale($locale);
        IlluminateCarbon::setLocale($locale);

        // Keep parent-mode navigation consistent across public pages
        // (Kalkulator & Edukasi) after opening a child's parent portal.
        View::composer('layouts.guest', function ($view) {
            $existing = $view->getData()['child'] ?? null;
            if ($existing && !empty($existing->public_token)) {
                return;
            }

            $token = session('parent_public_token');
            if ($token) {
                $child = Child::where('public_token', $token)->first();
                if ($child) {
                    $view->with('child', $child);
                }
            }
        });
    }
}
