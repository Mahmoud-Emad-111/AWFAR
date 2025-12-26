<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RateDriverController extends Controller
{
    //

    public function GetRate(){
         return $driver=auth('driver')->user();
        return $driver->rates;
    }
}
