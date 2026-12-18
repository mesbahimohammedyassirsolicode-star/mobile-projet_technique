<?php

namespace App\Http\Controllers;

class CalculatorController extends Controller
{
    public function sum(float $a, float $b): float
    {
        return $a + $b;
    }
}