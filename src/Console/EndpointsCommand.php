<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Datacenter\Console;

use Illuminate\Console\Command;

/** Lists the HiTechCloud Data Center endpoints covered by the SDK. */
final class EndpointsCommand extends Command
{
    /** @var list<array{0: string, 1: string, 2: string, 3: string}> */
    public const ENDPOINTS = [
        ['GET', '/service', 'services->service()', ''],
        ['GET', '/service/{id}', 'services->serviceDetails()', ''],
        ['GET', '/service/{id}/methods', 'services->serviceMethods()', ''],
        ['POST', '/service/{id}/cancel', 'services->serviceCancel()', 'dangerous'],
        ['GET', '/service/{id}/label', 'services->serviceGetLabel()', ''],
        ['POST', '/service/{id}/label', 'services->serviceSetLabel()', ''],
        ['POST', '/service/{id}/renew', 'services->serviceRenew()', 'dangerous'],
        ['GET', '/service/{id}/cycle', 'services->serviceCycle()', ''],
        ['POST', '/service/{id}/cycle', 'services->serviceCycleSet()', ''],
        ['GET', '/service/{id}/invmgr/builds', 'inventoryManagerProvisioning->builds()', ''],
        ['GET', '/service/{id}/reinstall/templates', 'bareMetalColocation->templates()', ''],
        ['POST', '/service/{id}/diag/cancel', 'bareMetalColocation->diagstop()', ''],
        ['GET', '/service/{id}/diag/templates', 'bareMetalColocation->diag()', ''],
        ['GET', '/service/{id}/diag', 'bareMetalColocation->diagstatus()', ''],
        ['POST', '/service/{id}/diag', 'bareMetalColocation->diagstart()', ''],
        ['GET', '/service/{id}/rescue/templates', 'bareMetalColocation->recovery()', ''],
        ['GET', '/service/{id}/rescue', 'bareMetalColocation->recoverystatus()', ''],
        ['POST', '/service/{id}/rescue', 'bareMetalColocation->recoverystart()', ''],
        ['POST', '/service/{id}/rescue/cancel', 'bareMetalColocation->recoverystop()', ''],
        ['GET', '/service/{id}/info', 'bareMetalColocation->serverinfo()', ''],
        ['POST', '/service/{id}/hostname', 'bareMetalColocation->hostname()', ''],
        ['GET', '/service/{id}/ips', 'bareMetalColocation->ips()', ''],
        ['POST', '/service/{id}/ips', 'bareMetalColocation->ipsadd()', ''],
        ['GET', '/service/{id}/vlans', 'bareMetalColocation->vlans()', ''],
        ['GET', '/service/{id}/ips/{ip}', 'bareMetalColocation->ip()', ''],
        ['POST', '/service/{id}/ips/{ip}', 'bareMetalColocation->ipsedit()', ''],
        ['DELETE', '/service/{id}/ips/{ip}', 'bareMetalColocation->ipsdel()', ''],
        ['POST', '/service/{id}/reboot', 'bareMetalColocation->reboot()', ''],
        ['POST', '/service/{id}/poweroff', 'bareMetalColocation->poweroff()', ''],
        ['POST', '/service/{id}/poweron', 'bareMetalColocation->poweron()', ''],
        ['GET', '/serverstock', 'bareMetalColocation->stock()', ''],
        ['GET', '/service/{id}/pdu', 'collocationServices->outlets()', ''],
        ['GET', '/service/{id}/pdu/{port}', 'collocationServices->status()', ''],
        ['POST', '/service/{id}/pdu/{port}', 'collocationServices->setStatus()', ''],
        ['GET', '/service/{id}/easydcim/info', 'easyDcim->info()', ''],
        ['GET', '/service/{id}/easydcimcolo/info', 'easyDcimcolocation->info2()', ''],
    ];

    /** @var string */
    protected $signature = 'hitechcloud:datacenter:endpoints';

    /** @var string */
    protected $description = 'List the HiTechCloud Data Center API endpoints available through the SDK';

    public function handle(): int
    {
        $this->table(['Method', 'Path', 'SDK call', 'Notes'], self::ENDPOINTS);
        $this->line(\count(self::ENDPOINTS) . ' endpoints. Facade: HiTechCloudDatacenter::client()->...');

        return self::SUCCESS;
    }
}
