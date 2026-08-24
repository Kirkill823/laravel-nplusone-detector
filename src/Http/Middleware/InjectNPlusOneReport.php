<?php

namespace Kirkill823\NPlusOneDetector\Http\Middleware;

use Closure;
use Kirkill823\NPlusOneDetector\Detector;
use Kirkill823\NPlusOneDetector\Support\HtmlReportInjector;

class InjectNPlusOneReport
{
    public function __construct(protected Detector $detector) {}

    public function handle($request, Closure $next)
    {
        $response = $next($request);

        // Never inject in production, even if the flag was left on by mistake.
        if (! config('nplusone.html_comment.enabled', false) || app()->environment('production')) {
            return $response;
        }

        if (! method_exists($response, 'getContent') || ! $this->detector->hasViolations()) {
            return $response;
        }

        return (new HtmlReportInjector())->inject($response, $this->detector->getViolations());
    }
}
