<?php

namespace Kirkill823\NPlusOneDetector\DebugBar;

use DebugBar\DataCollector\DataCollector;
use DebugBar\DataCollector\Renderable;
use Kirkill823\NPlusOneDetector\Detector;

class NPlusOneDebugbarCollector extends DataCollector implements Renderable
{
    public function __construct(protected Detector $detector) {}

    public function collect(): array
    {
        $violations = $this->detector->getViolations();

        return [
            'count' => count($violations),
            'violations' => array_map(function ($v) {
                return [
                    'sql' => $v['sql'] ?? '',
                    'count' => $v['count'] ?? 0,
                    'source' => ($v['trace']['file'] ?? '?') . ':' . ($v['trace']['line'] ?? 0),
                    'blade' => ! empty($v['triggered_in_blade']),
                ];
            }, $violations),
        ];
    }

    public function getName(): string
    {
        return 'nplusone';
    }

    public function getWidgets(): array
    {
        return [
            'nplusone' => [
                'icon' => 'database',
                'tooltip' => 'N+1 Queries',
                'map' => 'nplusone.count',
                'default' => '0',
            ],
            'nplusone:badge' => [
                'map' => 'nplusone.count',
                'default' => '0',
            ],
        ];
    }
}
