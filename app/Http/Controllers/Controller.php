<?php

namespace App\Http\Controllers;

abstract class Controller
{
    return view('home', ['indicators' => Indicator::all()]);
}
