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

        return response('UNAVAILABLE', 503);
    }

    return response('OK', 200);
});
Route::get('/version', function () {
	return 'Release '.basename(base_path());
});
Route::get('/notes', function () {
        return 'Notes with text: '.DB::table('notes')->whereNotNull('body')->count();
});
