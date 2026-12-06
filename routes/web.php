<?php

use Illuminate\Support\Facades\Route;
use App\Models\Indicator;

Route::get('/', function () {
    return view('home', ['indicators' => Indicator::all()]);
});