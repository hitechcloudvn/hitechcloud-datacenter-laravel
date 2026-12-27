<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Datacenter\Console;

use Illuminate\Console\Command;
use HiTechCloud\Datacenter\DatacenterClient;
use HiTechCloud\Datacenter\Exception\ApiError;

/** Checks connectivity and credentials by calling service (GET /service). */
final class PingCommand extends Command
{
    /** @var string */
    protected $signature = 'hitechcloud:datacenter:ping';

    /** @var string */
    protected $description = 'Check the connection to HiTechCloud Data Center';

    public function handle(DatacenterClient $client): int
    {
        $this->line('Base URL: ' . $client->transport->baseUrl);
        try {
            $result = $client->services->service();
        } catch (ApiError $error) {
            $this->error(sprintf('HTTP %d %s: %s', $error->status, $error->errorCode ?? '', $error->getMessage()));

            return self::FAILURE;
        }
        $this->info('OK: GET /service');
        $this->line((string) json_encode($result, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        return self::SUCCESS;
    }
}
