<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Utils;

class CalculateController extends Controller
{
    // Added default values to avoid "Too few arguments" error
    public function index($param1 = 0, $param2 = 0)
    {
        Log::info('=========== Start Index Function ===========');
        Log::info('Input Parameters', ['param1' => $param1, 'param2' => $param2]);

        $utils = new Utils();

        $sum = $utils->addNumbers($param1, $param2);
        $product = $utils->product($param1, $param2);
        $difference = $utils->difference($param1, $param2);
        $quotient = $utils->quotient($param1, $param2);

        Log::info('=========== End Index Function ===========');
        
        return view('calculate', compact('param1', 'param2', 'sum', 'difference', 'product', 'quotient'));
    }
}