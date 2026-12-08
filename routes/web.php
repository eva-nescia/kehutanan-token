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

Route::get('/indikator/{indicator}/unduh', function (Indicator $indicator) {
    $path = public_path('downloads/' . $indicator->id . '.csv');
    abort_unless(file_exists($path), 404);

    return response()->download(
        $path,
        Str::slug($indicator->name) . '.csv',
        ['Content-Type' => 'text/csv; charset=UTF-8']
    );
})->name('indikator.unduh');