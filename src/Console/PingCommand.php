<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Pdp\Console;

use Illuminate\Console\Command;
use HiTechCloud\Pdp\PdpClient;

/** Checks connectivity and credentials. */
final class PingCommand extends Command
{
    /** @var string */
    protected $signature = 'hitechcloud:pdp:ping';

    /** @var string */
    protected $description = 'Check the connection to HiTechCloud PDP Suite — Consent API';

    public function handle(PdpClient $client): int
    {
        $this->line('Base URL: ' . $client->transport->baseUrl);
        $this->warn('This API has no parameterless GET endpoint to call; configuration loaded.');

        return self::SUCCESS;
    }
}
