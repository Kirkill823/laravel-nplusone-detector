<?php

namespace Kirkill823\NPlusOneDetector\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Log;
use Kirkill823\NPlusOneDetector\Detector;
use Kirkill823\NPlusOneDetector\Exceptions\NPlusOneException;

class NPlusOneMiddleware
{
    public function __construct(protected Detector $detector) {}

    public function handle($request, Closure $next)
    {
        $response = $next($request);

        if ($this->detector->hasViolations()) {
            $violations = $this->detector->getViolations();
            $strategy = config('nplusone.strategy');

            if ($strategy === 'log' || $strategy === 'both') {
                foreach ($violations as $v) {
                    Log::warning("N+1 Detected: {$v['sql']} at {$v['trace']['file']}:{$v['trace']['line']}");
                }
            }

            if ($strategy === 'exception' || $strategy === 'both') {
                throw new NPlusOneException($violations);
            }
        }

        return $response;
    }
}
