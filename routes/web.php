<?php

use App\Http\Controllers\LeadController;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->file(public_path('home.html'));
});

Route::post('/leads', [LeadController::class, 'store'])->middleware('throttle:8,1');

Route::get('/inbox', function (Request $request) {
    $key = (string) config('app.inbox_key');
    abort_if($key === '' || $request->query('k') !== $key, 404);

    return view('inbox', [
        'leads' => Lead::query()->latest()->get(),
    ]);
});
