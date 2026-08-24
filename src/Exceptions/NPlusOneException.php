<?php

namespace Kirkill823\NPlusOneDetector\Exceptions;

use Illuminate\Http\Request;
use RuntimeException;

class NPlusOneException extends RuntimeException
{
    public function __construct(protected array $violations)
    {
        $message = "N+1 Query Detected!\n";

        foreach ($violations as $v) {
            $message .= "SQL: {$v['sql']} in {$v['trace']['file']} on line {$v['trace']['line']}\n";
        }

        parent::__construct($message);
    }

    /**
     * Render the exception as an actual 500 HTTP response.
     * (Previously only the exception "code" was set to 500, which does
     * not by itself control the HTTP status Laravel returns.)
     */
    public function render(Request $request)
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'N+1 query detected.',
                'violations' => array_values(array_map(fn ($v) => [
                    'sql' => $v['sql'],
                    'file' => $v['trace']['file'] ?? null,
                    'line' => $v['trace']['line'] ?? null,
                    'count' => $v['count'] ?? null,
                ], $this->violations)),
            ], 500);
        }

        return response($this->getMessage(), 500)->header('Content-Type', 'text/plain');
    }
}
