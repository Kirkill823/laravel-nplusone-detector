<?php

namespace Kirkill823\NPlusOneDetector\Tests;

use Kirkill823\NPlusOneDetector\Detector;

class DetectorTest extends TestCase
{
    public function test_it_flags_a_repeated_query_from_the_same_source_as_a_violation(): void
    {
        $detector = new Detector();

        for ($i = 0; $i < 3; $i++) {
            $detector->addQuery('select * from `posts` where `user_id` = ?', [$i], 1.0);
        }

        $this->assertTrue($detector->hasViolations());
    }

    public function test_it_does_not_flag_a_query_below_threshold(): void
    {
        config(['nplusone.threshold' => 5]);

        $detector = new Detector();

        $detector->addQuery('select * from `posts` where `user_id` = ?', [1], 1.0);

        $this->assertFalse($detector->hasViolations());
    }

    public function test_whitelisted_table_is_never_flagged(): void
    {
        config(['nplusone.ignore.tables' => ['settings']]);
        config(['nplusone.threshold' => 1]);

        $detector = new Detector();

        for ($i = 0; $i < 5; $i++) {
            $detector->addQuery('select * from `settings` where `key` = ?', [$i], 1.0);
        }

        $this->assertFalse($detector->hasViolations());
    }
}
