<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutPageController extends Controller
{
    public function aboutPage() {
        return "<h1>Lydia Paula Astejada</h1>
                <p>From PUP Sta. Mesa, Manila, Philippines. She wants to travel the world.</p>";
    }

    public function userLabel($year, $school, $mission) {
        return "Year: $year, School: $school, Mission: $mission";
    }
}