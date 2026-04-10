<?php

use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
	return response() ->json([
		'status' => 'ok',
		'service' => 'backend',
	]);
});
Route::get('/', function () {
    return "Backend is running";
});
