<?php

namespace Kirkill823\NPlusOneDetector;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Events\QueryExecuted;

class NPlusOneServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/nplusone.php', 'nplusone');

        $this->app->singleton(Detector::class, function () {
            return new Detector();
        });
    }

    public function boot()
    {
        if ($this->app->runningInConsole() || !$this->app->environment('local')) {
            return;
        }

        $this->publishes([
            __DIR__.'/../config/nplusone.php' => config_path('nplusone.php'),
        ]);

        $detector = $this->app->make(Detector::class);

        DB::listen(function (QueryExecuted $query) use ($detector) {
            $detector->addQuery($query->sql, $query->bindings, $query->time);
        });
    }
}