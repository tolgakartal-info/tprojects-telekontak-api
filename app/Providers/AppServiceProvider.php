<?php

namespace App\Providers;

use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        Scramble::ignoreDefaultRoutes();

        $addSanctumSecurity = function (OpenApi $openApi) {
            $openApi->secure(
                SecurityScheme::http('bearer', 'Sanctum')
            );
        };

        Scramble::registerApi('v1', [
            'api_path' => 'api/v1',
            'info' => [
                'version' => '1.0.0',
            ],
        ])->withDocumentTransformers($addSanctumSecurity);

        Scramble::registerApi('v2', [
            'api_path' => 'api/v2',
            'info' => [
                'version' => '2.0.0',
            ],
        ])->withDocumentTransformers($addSanctumSecurity);
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);

        Gate::define('viewApiDocs', function ($user = null) {
            return true;
        });
    }
}