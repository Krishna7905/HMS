<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// Interface ↔ Repository Bindings
use App\Interfaces\PatientRepositoryInterface;
use App\Repositories\PatientRepository;
use App\Interfaces\BedRepositoryInterface;
use App\Repositories\BedRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind both interfaces here
        $this->app->bind(PatientRepositoryInterface::class, PatientRepository::class);
        $this->app->bind(BedRepositoryInterface::class, BedRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
