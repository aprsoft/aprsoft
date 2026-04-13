<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
        
    protected $listen = [\Illuminate\Queue\Events\JobFailed::class => [\App\Listeners\LogFailedJob::class,],];
            
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
