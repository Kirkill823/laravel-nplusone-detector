<?php

namespace Kirkill823\NPlusOneDetector;

use Kirkill823\NPlusOneDetector\Support\Whitelist;

class Detector
{
    protected array $queries = [];
    protected array $violations = [];

    protected Whitelist $whitelist;

    public function __construct(?Whitelist $whitelist = null)
    {
        $this->whitelist = $whitelist ?? new Whitelist();
    }

    public function addQuery($sql, $bindings, $time)
    {
        $trace = $this->findSource();

        if (! $trace) {
            return;
        }

        if ($this->whitelist->isIgnored($sql, $trace)) {
            return;
        }

        $fingerprint = md5($sql . $trace['file'] . $trace['line']);

        if (! isset($this->queries[$fingerprint])) {
            $this->queries[$fingerprint] = [
                'count' => 0,
                'sql' => $sql,
                'trace' => $trace,
                'triggered_in_blade' => $this->isTriggeredInBlade(),
            ];
        }

        $this->queries[$fingerprint]['count']++;

        $threshold = config('nplusone.threshold', 3);
        $blockBlade = config('nplusone.block_blade_queries', true);

        // Если один и тот же запрос в одном месте кода вызвался более N раз —
        // это N+1. Если запрос вызван прямо из Blade и block_blade_queries
        // включён, считаем нарушением сразу, независимо от threshold.
        $isOverThreshold = $this->queries[$fingerprint]['count'] > $threshold;
        $isBlockedBladeQuery = $blockBlade && $this->queries[$fingerprint]['triggered_in_blade'];

        if ($isOverThreshold || $isBlockedBladeQuery) {
            $this->violations[$fingerprint] = $this->queries[$fingerprint];
        }
    }

    public function hasViolations(): bool
    {
        return ! empty($this->violations);
    }

    public function getViolations(): array
    {
        return $this->violations;
    }

    protected function findSource()
    {
        $trace = collect(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS))
            ->first(function ($frame) {
                return isset($frame['file']) &&
                       ! str_contains($frame['file'], 'vendor/') &&
                       ! str_contains($frame['file'], 'Detector.php');
            });

        return $trace;
    }

    protected function isTriggeredInBlade(): bool
    {
        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);

        foreach ($trace as $frame) {
            if (isset($frame['class']) && str_contains($frame['class'], 'Illuminate\View\Engines\CompilerEngine')) {
                return true;
            }

            if (isset($frame['file']) && str_contains($frame['file'], 'storage/framework/views')) {
                return true;
            }
        }

        return false;
    }
}
