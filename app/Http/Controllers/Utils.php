<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class utils extends Controller
{
    public function addNumbers($param1, $param2){
        Log::info('addNumbers called', ['param1' => $param1, 'param2' => $param2]);
        $result = $param1 + $param2;
        Log::info('addNumbers result', ['result' => $result]);
        return $result;
    }

    public function difference($param1, $param2){
        Log::info('difference called', ['param1' => $param1, 'param2' => $param2]);
        $result = $param1 - $param2;
        Log::info('difference result', ['result' => $result]);
        return $result;
    }

    public function product($param1, $param2)
    {
        Log::info('product called', ['param1' => $param1, 'param2' => $param2]);
        $result = $param1 * $param2;
        Log::info('product result', ['result' => $result]);
        return $result;
    }

    public function quotient($param1, $param2){
        Log::info('quotient called', ['param1' => $param1, 'param2' => $param2]);
        if ($param2 == 0) {
            Log::warning('Division by zero attempted');
            return "Error: Division by zero is not allowed.";
        } else {
            $result = $param1 / $param2;
            Log::info('quotient result', ['result' => $result]);
            return $result;
        }
    }

}