<?php

declare(strict_types=1);

namespace HiTechCloud\Laravel\Datacenter\Tests;

use HiTechCloud\Laravel\Core\CoreServiceProvider;
use HiTechCloud\Laravel\Datacenter\Facades\Datacenter;
use HiTechCloud\Laravel\Datacenter\DatacenterServiceProvider;
use HiTechCloud\Datacenter\HttpSender;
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
        $this->app->forgetInstance(\HiTechCloud\Datacenter\DatacenterClient::class);
        Datacenter::clearResolvedInstances();
    }

    protected function getPackageProviders($app): array
    {
        return [CoreServiceProvider::class, DatacenterServiceProvider::class];
    }

    protected function getPackageAliases($app): array
    {
        return ['HiTechCloudDatacenter' => Datacenter::class];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('hitechcloud-datacenter.base_url', 'https://api.example.test/v1');
        $app['config']->set('hitechcloud-datacenter.key', 'test_key');
    }
}
