<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Pdp\Tests;

use HiTechCloud\Laravel\Pdp\Console\EndpointsCommand;
use HiTechCloud\Laravel\Pdp\Facades\Pdp;
use HiTechCloud\Pdp\PdpClient;
use HiTechCloud\Pdp\Exception\NotFoundError;

final class PackageTest extends TestCase
{
    public function testClientIsBoundFromConfig(): void
    {
        $client = $this->app->make(PdpClient::class);
        self::assertSame($client, $this->app->make('hitechcloud-pdp'));
        self::assertSame($client, Pdp::client());
        self::assertSame('https://api.example.test/v1', $client->transport->baseUrl);
    }

    public function testRequestsGoThroughTheFakeSender(): void
    {
        Pdp::request('GET', '/anything');
        self::assertSame('/v1/anything', parse_url($this->sender->calls[0]['url'], PHP_URL_PATH));
        self::assertSame('GET', $this->sender->calls[0]['method']);
        self::assertStringContainsString('laravel/', $this->sender->calls[0]['headers']['User-Agent']);
    }

    public function testApiErrorsAreTyped(): void
    {
        $this->useSender(new MockSender(404, '{"error":{"code":"not_found","message":"missing"}}'));
        $this->expectException(NotFoundError::class);
        Pdp::request('GET', '/missing');
    }

    public function testEndpointsCommand(): void
    {
        self::assertCount(3, EndpointsCommand::ENDPOINTS);
        $this->artisan('hitechcloud:pdp:endpoints')
            ->expectsOutputToContain('/banner.js')
            ->assertExitCode(0);
    }

    public function testPingCommand(): void
    {
        $this->artisan('hitechcloud:pdp:ping')->expectsOutputToContain('https://api.example.test/v1')->assertExitCode(0);
    }

    public function testAboutCommandListsThePackage(): void
    {
        $this->artisan('hitechcloud:about')->expectsOutputToContain('hitechcloud/pdp-laravel')->assertExitCode(0);
    }
}
