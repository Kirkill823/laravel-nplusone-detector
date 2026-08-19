<?php

namespace Kirkill823\NPlusOneDetector\Exceptions;

use RuntimeException;

class NPlusOneException extends RuntimeException
{
    public function __construct(array $violations)
    {
        $message = "N+1 Query Detected!\n";
        foreach ($violations as $v) {
            $message .= "SQL: {$v['sql']} in {$v['trace']['file']} on line {$v['trace']['line']}\n";
        }
        
        parent::__construct($message, 500);
    }
}