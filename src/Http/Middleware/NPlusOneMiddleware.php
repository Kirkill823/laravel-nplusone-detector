<?php

namespace Kirkill823\NPlusOneDetector\Http\Middleware;

use Closure;
use YourName\NPlusOneDetector\Detector;
use YourName\NPlusOneDetector\Exceptions\NPlusOneException;
use Illuminate\Support\Facades\Log;

class NPlusOneMiddleware
{
    public function __construct(protected Detector $detector) {}

    public function handle($request, Closure $next)
    {
        $response = $next($request);

        if ($this->detector->hasViolations()) {
            $violations = $this->detector->getViolations();

            // Логирование
            if (config('nplusone.strategy') === 'log' || config('nplusone.strategy') === 'both') {
                foreach ($violations as $v) {
                    Log::warning("N+1 Detected: {$v['sql']} at {$v['trace']['file']}:{$v['trace']['line']}");
                }
            }

            //  Режим 500 (Exception)
            if (config('nplusone.strategy') === 'exception' || config('nplusone.strategy') === 'both') {
                throw new NPlusOneException($violations);
            }
        }

        return $response;
    }
}