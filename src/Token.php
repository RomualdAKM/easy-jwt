<?php

namespace HeSystems\Jwt;

use Closure;
use Exception;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Token
{
    private $secret;

    public function __construct()
    {
        $this->secret = config('jwt.secret');
        if (empty($this->secret)) {
            throw new Exception('JWT secret is not configured.');
        }
    }

    private function base64UrlEncode($data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode($data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }
        $decoded = base64_decode(strtr($data, '-_', '+/'));
        if ($decoded === false) {
            throw new Exception('Invalid Base64URL encoding.');
        }
        return $decoded;
    }

    public function generate(mixed $user, int $ttl = 3600): string
    {
        $header = ['typ' => 'JWT', 'alg' => 'HS256'];

        $payload = [
            'sub' => $user['id'] ?? null,   // Subject (user ID)
            'user' => $user,
            'iat' => time(),                // Issued at
            'exp' => time() + $ttl,         // Expiration
        ];

        $base64Header = $this->base64UrlEncode(json_encode($header));
        $base64Payload = $this->base64UrlEncode(json_encode($payload));

        $signature = hash_hmac('sha256', "$base64Header.$base64Payload", $this->secret, true);
        $base64Signature = $this->base64UrlEncode($signature);

        return "$base64Header.$base64Payload.$base64Signature";
    }


    private function decode($jwt): array
    {
        if (!is_string($jwt)) {
            throw new Exception('JWT must be a string.');
        }

        $parts = explode('.', $jwt);
        if (count($parts) !== 3) {
            throw new Exception('Invalid JWT format.');
        }

        list($base64Header, $base64Payload, $base64Signature) = $parts;

        $signatureCheck = hash_hmac(
            'sha256',
            "$base64Header.$base64Payload",
            $this->secret,
            true
        );
        if (!hash_equals($this->base64UrlEncode($signatureCheck), $base64Signature)) {
            throw new Exception('Invalid JWT signature.');
        }

        $payload = json_decode($this->base64UrlDecode($base64Payload), true);
        if ($payload === null) {
            throw new Exception('Invalid JSON payload.');
        }

        return $payload;



    }

    public function getUser(string $jwt)
    {
        return $this->decode($jwt)['user'];
    }


    public function handle(Request $request, Closure $next): Response
    {


        $parts = (explode(' ', $request->header('Authorization')));
        $token = $parts[array_key_last($parts)];


        try {

            $user = $this->getUser($token);
            $request->merge(["user" => $user]);
            return $next($request);

        } catch (Exception $e) {
            return response()->json(["message" => "Unauthenticated", $e->getMessage()], 403);
        }


    }


}