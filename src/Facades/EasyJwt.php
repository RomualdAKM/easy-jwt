<?php

namespace HeSystems\Jwt\Facades;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Facade;
use Symfony\Component\HttpFoundation\Response;

/**
 * @method static string generate(mixed $user, int $ttl)
 * @method static array getUser(string $jwt)
 * @method static Response handle(Request $request, Closure $next)
 */
class EasyJwt extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'jwt';
    }
}