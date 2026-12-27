<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Pdp\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\Pdp\PdpClient.
 *
 * @property-read \HiTechCloud\Pdp\Resources\ConsentResource $consent
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\Pdp\PdpClient
 */
final class Pdp extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-pdp';
    }

    /** The underlying client, for resource access: Pdp::client()->consent->... */
    public static function client(): \HiTechCloud\Pdp\PdpClient
    {
        /** @var \HiTechCloud\Pdp\PdpClient */
        return static::getFacadeRoot();
    }
}
