<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Datacenter;

use HiTechCloud\Laravel\Core\BaseServiceProvider;
use HiTechCloud\Laravel\Core\ConfigRepository;
use Illuminate\Contracts\Foundation\Application;
use HiTechCloud\Datacenter\DatacenterClient;
use HiTechCloud\Datacenter\HttpSender;

/** Registers the HiTechCloud Data Center client, facade alias, commands. */
final class DatacenterServiceProvider extends BaseServiceProvider
{
    public const VERSION = '0.1.0';

    protected function configKey(): string
    {
        return 'hitechcloud-datacenter';
    }

    protected function configPath(): string
    {
        return __DIR__ . '/../config/hitechcloud-datacenter.php';
    }

    protected function clientClass(): string
    {
        return DatacenterClient::class;
    }

    protected function packageName(): string
    {
        return 'hitechcloud/datacenter-laravel';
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

        return new DatacenterClient($options);
    }
}
