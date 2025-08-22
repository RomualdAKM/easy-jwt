<?php

namespace HeSystems\Jwt\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string generate(array $payload)
 * @method static array decode(string $jwt)
 */
class Jwt extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'jwt';
    }
}