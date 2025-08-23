<?php

namespace HeSystems\Jwt\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static string generate(mixed $user, int $ttl)
 * @method static array getUser(string $jwt)
 */
class EasyJwt extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'jwt';
    }
}