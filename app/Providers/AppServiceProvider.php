<?php

namespace App\Providers;

use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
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
        Gate::before(function ($user, string $ability) {
            if ($ability === 'viewScramble') {
                return true;
            }

            return null;
        });

        Gate::define('viewScramble', fn ($user = null): bool => true);

        if (class_exists(Scramble::class)) {
            $version = request()->query('v', session('scramble_version', 'v1'));
            if (! in_array($version, ['v1', 'v2'], true)) {
                $version = 'v1';
            }

            if (request()->hasSession()) {
                session(['scramble_version' => $version]);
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
                })
                ->withDocumentTransformers(function (OpenApi $openApi) {
                    $openApi->secure(
                        SecurityScheme::http('bearer', 'JWT')
                    );
                });
        }
    }
}