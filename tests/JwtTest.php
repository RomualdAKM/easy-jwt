<?php

namespace HeSystems\Jwt\Tests;

use HeSystems\Jwt\HeSystemsServiceProvider;
use Orchestra\Testbench\TestCase;

class JwtTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [HeSystemsServiceProvider::class];
    }

    protected function getPackageAliases($app)
    {
        return [
            'Jwt' => 'HeSystems\Jwt\Facades\Jwt',
        ];
    }

    protected function getEnvironmentSetUp($app)
    {
        $app['config']->set('jwt.secret', 'test-secret-key');
    }

    public function testGenerateAndDecodeJwt()
    {
        $payload = ['user_id' => 1, 'exp' => time() + 3600];
        $token = \Jwt::generate($payload);
        $decoded = \Jwt::decode($token);

        $this->assertEquals($payload, $decoded);
    }

    public function testInvalidJwtFormat()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Invalid JWT format.');
        \Jwt::decode('invalid.token');
    }

    public function testInvalidSignature()
    {
        $payload = ['user_id' => 1];
        $token = \Jwt::generate($payload);
        $invalidToken = $token . 'tampered';
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Invalid JWT signature.');
        \Jwt::decode($invalidToken);
    }
}