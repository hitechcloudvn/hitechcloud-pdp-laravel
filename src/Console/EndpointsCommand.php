<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Pdp\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud PDP Suite — Consent API endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['GET', '/banner.js', 'consent->getBannerScript()', 'public'],
        ['GET', '/open/sites/{pk}/config', 'consent->getSiteConfig()', 'public'],
        ['POST', '/open/sites/{pk}/consents', 'consent->recordConsent()', 'public'],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:pdp:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud PDP Suite — Consent API API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudPdp::client()->...');

        return self::SUCCESS;
    }
}
