<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/health', function () {
    try {
        DB::select('select 1');
    } catch (Throwable $e) {
        report($e);

        return response('UNAVAILABLE', 200);
    }

    return response('OK', 200);
});
