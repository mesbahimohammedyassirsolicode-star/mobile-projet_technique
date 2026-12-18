<?php

namespace App\Services;

class CalculatorService
{
    public function sum(float $x, float $y): float
    {
        return $x + $y;
    }
}