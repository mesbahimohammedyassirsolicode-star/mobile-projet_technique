<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\CalculatorService;

class CalculatorServiceTest extends TestCase
{
    public function test_it_can_sum_two_numbers(): void
    {
        $calculator = new CalculatorService();

        $result = $calculator->sum(10, 20);

        $this->assertEquals(30, $result);
    }
}