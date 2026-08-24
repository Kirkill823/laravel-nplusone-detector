<?php

namespace Kirkill823\NPlusOneDetector\Tests;

use Kirkill823\NPlusOneDetector\NPlusOneServiceProvider;
use Orchestra\Testbench\TestCase as OrchestraTestCase;

abstract class TestCase extends OrchestraTestCase
{
    protected function getPackageProviders($app)
    {
        return [
            NPlusOneServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app)
    {
        $app['config']->set('nplusone.enabled', true);
        $app['config']->set('nplusone.threshold', 2);
        $app['config']->set('database.default', 'testbench');
        $app['config']->set('database.connections.testbench', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }
}
