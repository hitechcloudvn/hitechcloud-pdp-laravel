<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Pdp;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\Pdp\PdpClient;
use HiTechCloud\Pdp\HttpSender;

/** Registers the HiTechCloud PDP Suite — Consent API client, facade alias, commands. */
final class PdpServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-pdp';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-pdp.php';
    }

    protected function clientClass(): string
    {
        return PdpClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/pdp-laravel';
    }

    protected function packageVersion(): string
    {
        return self::VERSION;
    }

    protected function commandClasses(): array
    {
        return [Console\PingCommand::class, Console\EndpointsCommand::class];
    }

    protected function makeClient(Application $app, array $config): object
    {
        $options = ConfigRepository::clientOptions($config);
        $options['userAgent'] = 'laravel/' . $app->version();
        $sender = $this->optional($app, HttpSender::class);
        if ($sender instanceof HttpSender) {
            $options['sender'] = $sender;
        }

        return new PdpClient($options);
    }
}
