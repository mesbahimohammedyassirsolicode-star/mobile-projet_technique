<?php

use Illuminate\Support\Facades\Route;
use App\Services\CalculatorService;

Route::get('/sum', function (CalculatorService $calculator) {

    $x = 10;
    $y = 20;
    $result = $calculator->sum($x, $y);

    return view('result', compact('x', 'y', 'result'));

});