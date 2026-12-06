<?php

namespace App\Providers;

use App\Console\Commands\MakeAdminUserCommand;
use App\Models\PermintaanOutbound;
use App\Observers\PermintaanOutboundObserver;
use Filament\Commands\MakeUserCommand;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(MakeUserCommand::class, MakeAdminUserCommand::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        PermintaanOutbound::observe(PermintaanOutboundObserver::class);
    }
}
