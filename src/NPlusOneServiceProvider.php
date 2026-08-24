<?php

namespace Kirkill823\NPlusOneDetector;

use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Kirkill823\NPlusOneDetector\DebugBar\NPlusOneDebugbarCollector;
use Kirkill823\NPlusOneDetector\Http\Middleware\InjectNPlusOneReport;
use Kirkill823\NPlusOneDetector\Http\Middleware\NPlusOneMiddleware;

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
        $this->publishes([
            __DIR__.'/../config/nplusone.php' => config_path('nplusone.php'),
        ], 'nplusone-config');

        // Previously this only checked environment('local') and ignored the
        // 'enabled' config value entirely. Now the config flag is authoritative.
        if ($this->app->runningInConsole() || ! config('nplusone.enabled')) {
            return;
        }

        $detector = $this->app->make(Detector::class);

        DB::listen(function (QueryExecuted $query) use ($detector) {
            $detector->addQuery($query->sql, $query->bindings, $query->time);
        });

        $this->app['router']->pushMiddlewareToGroup('web', NPlusOneMiddleware::class);

        if (config('nplusone.html_comment.enabled')) {
            $this->app['router']->pushMiddlewareToGroup('web', InjectNPlusOneReport::class);
        }

        $this->registerDebugbarCollector();
    }

    protected function registerDebugbarCollector(): void
    {
        if (! config('nplusone.debugbar', true)) {
            return;
        }

        if (! class_exists(\Barryvdh\Debugbar\Facades\Debugbar::class) || ! $this->app->bound('debugbar')) {
            return;
        }

        /** @var \DebugBar\DebugBar $debugbar */
        $debugbar = $this->app->make('debugbar');

        if ($debugbar->hasCollector('nplusone')) {
            return;
        }

        $debugbar->addCollector(
            new NPlusOneDebugbarCollector($this->app->make(Detector::class))
        );
    }
}
