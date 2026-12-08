<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Indicator;

Route::get('/', function () {
    return view('home', ['indicators' => Indicator::all()]);
})->name('home');

Route::get('/indikator/{indicator}', fn (Indicator $indicator) => view('details', compact('indicator')))->name('indikator.show');

Route::get('/katalog', function (Request $request) {
    $q = $request->query('q');
    $indicators = Indicator::when($q, fn ($query) => $query->where('name', 'like', "%{$q}%"))->get();
    return view('katalog', compact('indicators'));
})->name('katalog');

Route::permanentRedirect('/forestix', '/');
Route::permanentRedirect('/statistik', '/');
// KE-18: old portal addresses (/forestix, /statistik) redirect (301) to the single portal
