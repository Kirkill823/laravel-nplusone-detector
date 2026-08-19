<?php

namespace Kirkill823\NPlusOneDetector;

use Illuminate\Support\Collection;

class Detector
{
    protected array $queries = [];
    protected array $violations = [];

    public function addQuery($sql, $bindings, $time)
    {
        $trace = $this->findSource();
        
        if (!$trace) return;

        $fingerprint = md5($sql . $trace['file'] . $trace['line']);

        if (!isset($this->queries[$fingerprint])) {
            $this->queries[$fingerprint] = [
                'count' => 0,
                'sql' => $sql,
                'trace' => $trace,
            ];
        }

        $this->queries[$fingerprint]['count']++;

        // Если один и тот же запрос в одном месте кода вызвался более N раз
        if ($this->queries[$fingerprint]['count'] > config('nplusone.threshold', 3)) {
            $this->violations[$fingerprint] = $this->queries[$fingerprint];
        }
    }

    public function hasViolations(): bool
    {
        return !empty($this->violations);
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
                       !str_contains($frame['file'], 'vendor/') &&
                       !str_contains($frame['file'], 'Detector.php');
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