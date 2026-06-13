<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class FormController extends Controller
{
    public function showForm()
    {
        return view('form');
    }

    public function handleForm(Request $request)
    {  
    $request->validate([
        'first_name'  => ['bail', 'required', 'min:2'],
        'last_name'   => ['bail', 'required', 'min:2'],
        'email'       => ['bail', 'required', 'email', 'ends_with:@gmail.com'],
        'password'    => ['required']
    ], [
        'first_name.required' => 'Oh no, need mo lagyan ng pangalan!',
        'first_name.min'      => 'Oh no, need mo ng hindi bababa sa 2 na character for first name!',

        'last_name.required'  => 'Oh no, need mo lagyan ng apilyedo!',
        'last_name.min'       => 'Oh no, need mo ng hindi bababa sa 2 na character for last name!',

        'email.required'      => 'Oh no, need mo need mo ng email address!',
        'email.email'         => 'Oh no, need mo ng valid email address!',
        'email.ends_with'     => 'Oh no, dapat nagtatapos sa @gmail.com',

        'password.required'   => 'Oh no, need mo lagyan ng password!'
    ]);

        Log::info($request->first_name);
        Log::info($request->middle_name);
        Log::info($request->last_name); 
        Log::info($request->email);
        Log::info($request->password);    
        $result = DB::table('users')->get();
        return $result;
    }
}


