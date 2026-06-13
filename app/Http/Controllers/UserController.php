<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function deletion() {
        return "User Deleted Successfully!";
    }

    public function userInputParameter($id, $name, $age) {
        return "User ID: $id, Name: $name, Age: $age";
    }
}