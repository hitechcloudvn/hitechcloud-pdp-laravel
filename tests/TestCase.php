<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Pdp\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\Pdp\Facades\Pdp;
use HiTechCloud\Laravel\Pdp\PdpServiceProvider;
use HiTechCloud\Pdp\HttpSender;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected MockSender $sender;

    protected function setUp(): void
    {
        parent::setUp();
        $this->useSender(new MockSender());
    }

    protected function useSender(MockSender $sender): void
    {
        $this->sender = $sender;
        $this->app->instance(HttpSender::class, $sender);
        $this->app->forgetInstance(\HiTechCloud\Pdp\PdpClient::class);
        Pdp::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, PdpServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudPdp' => Pdp::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-pdp.base_url', 'https://api.example.test/v1');
    }
}
