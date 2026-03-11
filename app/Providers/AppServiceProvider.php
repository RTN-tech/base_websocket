<?php

namespace App\Providers;

use App\Models\Ptba;
use App\Models\Ptt;
use App\Models\Ptm;
use App\Models\Tache;
use App\Models\Document;
use App\Observers\PtbaObserver;
use App\Observers\PttObserver;
use App\Observers\PtmObserver;
use App\Observers\TacheObserver;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Inertia\Inertia;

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
        Vite::prefetch(concurrency: 3);
        RedirectIfAuthenticated::redirectUsing(fn () => route('accueil'));
    }
}
