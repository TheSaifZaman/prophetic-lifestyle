<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\PropheticGuidanceService;
use App\Services\OpenAIClientWrapper;
use App\Contracts\OpenAIClientInterface;

class PropheticGuidanceServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // Bind the OpenAIClientInterface to our wrapper implementation
        $this->app->singleton(OpenAIClientInterface::class, function ($app) {
            return new OpenAIClientWrapper();
        });

        // Register the PropheticGuidanceService
        $this->app->singleton(PropheticGuidanceService::class, function ($app) {
            $client = $app->make(OpenAIClientInterface::class);
            return new PropheticGuidanceService($client);
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
