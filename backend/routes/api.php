<?php
/*
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EchoController;
use App\Http\Controllers\Api\TaskController;

Route::get('/echo', [EchoController::class, 'echo']);
Route::post('/echo', [EchoController::class, 'echo']);
Route::prefix('79049/v1')->group(function () {
Route::apiResource('tasks', TaskController::class);
});
Route::get('/test-create', function () {
    \App\Models\Task::create([
        'title' => 'Test Task',
        'description' => 'Created from browser',
        'status' => 'todo',
        'album_number' => '79049'
    ]);

    return 'Task created';
});*/
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\ShortLinkController;
use App\Http\Controllers\Api\RestaurantController;

Route::get('/tasks', [TaskController::class, 'index']);
Route::post('/tasks', [TaskController::class, 'store']);
Route::put('/tasks/{id}', [TaskController::class, 'update']);
Route::delete('/tasks/{id}', [TaskController::class, 'destroy']);
Route::get('/health', function () {
    return response()->json(['status' => 'ok']);
});
Route::prefix('79049/v1')->group(function () {
    Route::apiResource('short-links', ShortLinkController::class)
        ->only(['index', 'store', 'show']);
});
Route::prefix('79049/v1')->group(function () {

    Route::get(
        'restaurants/nearby',
        [RestaurantController::class, 'nearby']
    );

    Route::apiResource(
        'restaurants',
        RestaurantController::class
    );
});
