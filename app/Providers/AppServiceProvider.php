<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Http;

class AppServiceProvider extends ServiceProvider
{
    public function register() {}

    public function boot()
    {
        // Macro para llamadas a PokeAPI con timeout + retry
        Http::macro('poke', function () {
            return Http::timeout(8)->retry(2, 200);
        });
    }
}
