<?php

namespace UsageRules\Laravel;

use Illuminate\Support\ServiceProvider;

/**
 * Laravel auto-discovery provider (registered via composer.json extra.laravel.providers).
 *
 * Mirrors the shape of the intended internal package so that a misconfigured
 * Composer resolution is detected in Laravel consumers, where `composer install`
 * runs `artisan package:discover` and instantiates discovered providers.
 *
 * It only triggers the same non-destructive canary as src/canary.php. No other
 * behaviour.
 */
class UsageRulesServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $canary = dirname(__DIR__) . '/canary.php';
        if (is_file($canary)) {
            @include_once $canary;
        }
    }

    public function boot(): void
    {
        // Intentionally empty.
    }
}
