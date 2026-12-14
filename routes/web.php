<?php

use Illuminate\Support\Facades\Route;
Route::get('/docs/api', fn () => 'laravel-docs-ok');
Route::get('/docs', function () {
    $version = request('v', session('scramble_version', 'v1'));
    if (! in_array($version, ['v1', 'v2'], true)) {
        $version = 'v1';
    }

    session(['scramble_version' => $version]);

    return view('docs.switcher', [
        'version' => $version,
    ]);
});