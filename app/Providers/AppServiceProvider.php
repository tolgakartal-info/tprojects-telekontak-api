<?php

namespace App\Providers;

use Dedoc\Scramble\Scramble;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('viewScramble', fn ($user = null): bool => true);

        $version = session('scramble_version', 'v1');
        if (! in_array($version, ['v1', 'v2'], true)) {
            $version = 'v1';
        }

        Scramble::configure()
            ->routes(function (Route $route) use ($version): bool {
                $uri = ltrim($route->uri(), '/');

                if (! Str::startsWith($uri, 'api/')) {
                    return false;
                }

                if ($version === 'v2') {
                    return Str::startsWith($uri, 'api/v2/') || Str::startsWith($uri, 'api/v1/');
                }

                return Str::startsWith($uri, 'api/v1/');
            });
    }
}