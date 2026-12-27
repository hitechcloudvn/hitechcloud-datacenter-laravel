<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Datacenter\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * Facade for HiTechCloud\Datacenter\DatacenterClient.
 *
 * @property-read \HiTechCloud\Datacenter\Resources\ServicesResource $services
 * @property-read \HiTechCloud\Datacenter\Resources\InventoryManagerProvisioningResource $inventoryManagerProvisioning
 * @property-read \HiTechCloud\Datacenter\Resources\BareMetalColocationResource $bareMetalColocation
 * @property-read \HiTechCloud\Datacenter\Resources\CollocationServicesResource $collocationServices
 * @property-read \HiTechCloud\Datacenter\Resources\EasyDcimResource $easyDcim
 * @property-read \HiTechCloud\Datacenter\Resources\EasyDcimcolocationResource $easyDcimcolocation
 * @method static mixed request(string $method, string $path, array $options = [])
 *
 * @see \HiTechCloud\Datacenter\DatacenterClient
 */
final class Datacenter extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'hitechcloud-datacenter';
    }

    /** The underlying client, for resource access: Datacenter::client()->services->... */
    public static function client(): \HiTechCloud\Datacenter\DatacenterClient
    {
        /** @var \HiTechCloud\Datacenter\DatacenterClient */
        return static::getFacadeRoot();
    }
}
