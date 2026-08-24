<?php

namespace Kirkill823\NPlusOneDetector\Support;

use Illuminate\Support\Facades\Request as RequestFacade;
use Illuminate\Support\Str;

class Whitelist
{
    /**
     * Decide whether a violation should be ignored, given the raw SQL
     * and the source trace frame ['file' => ..., 'line' => ..., ...].
     */
    public function isIgnored(string $sql, ?array $trace): bool
    {
        if ($this->isTableIgnored($sql)) {
            return true;
        }

        if ($trace && $this->isPathIgnored($trace['file'] ?? null)) {
            return true;
        }

        if ($this->isRouteIgnored()) {
            return true;
        }

        return false;
    }

    protected function isTableIgnored(string $sql): bool
    {
        $ignored = config('nplusone.ignore.tables', []);

        if (empty($ignored)) {
            return false;
        }

        $table = $this->extractTable($sql);

        return $table !== null && in_array($table, $ignored, true);
    }

    protected function isPathIgnored(?string $file): bool
    {
        if (! $file) {
            return false;
        }

        $patterns = config('nplusone.ignore.paths', []);

        if (empty($patterns)) {
            return false;
        }

        $relative = str_replace(base_path() . DIRECTORY_SEPARATOR, '', $file);
        $relative = str_replace('\\', '/', $relative);

        foreach ($patterns as $pattern) {
            if (Str::is($pattern, $relative)) {
                return true;
            }
        }

        return false;
    }

    protected function isRouteIgnored(): bool
    {
        $patterns = config('nplusone.ignore.routes', []);

        if (empty($patterns)) {
            return false;
        }

        if (! RequestFacade::hasMacro('route') && ! app()->bound('request')) {
            return false;
        }

        $request = request();
        $current = $request?->route()?->getName() ?? $request?->path();

        if (! $current) {
            return false;
        }

        foreach ($patterns as $pattern) {
            if (Str::is($pattern, $current)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Best-effort extraction of the table name from a raw SQL string.
     * This is a heuristic (no SQL parser), good enough for FROM / INTO / UPDATE.
     */
    protected function extractTable(string $sql): ?string
    {
        if (preg_match('/(?:from|into|update)\s+`?"?([a-zA-Z0-9_\.]+)`?"?/i', $sql, $matches)) {
            return trim($matches[1], '`"');
        }

        return null;
    }
}
