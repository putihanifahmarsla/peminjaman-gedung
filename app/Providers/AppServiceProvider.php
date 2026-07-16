<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    // Register hanya di app service provider
    public function boot(): void
    {
        Carbon::setLocale('id');
        Paginator::useBootstrapFive();
    }
}
