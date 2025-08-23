<?php

namespace HeSystems\Jwt;

use Illuminate\Support\ServiceProvider;
use HeSystems\Jwt\Token;

class EasyJwtServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->publishes([
            __DIR__ . '/config/jwt.php' => config_path('jwt.php'),
        ], 'easy-jwt-config');
    }

    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/config/jwt.php', 'jwt');

        $this->app->singleton('jwt', function () {
            return new Token();
        });
    }
}
