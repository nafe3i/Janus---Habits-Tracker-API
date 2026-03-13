<?php

use App\Http\Controllers\HabitController;
use App\Http\Controllers\LogHabitController;
use App\Http\Controllers\UserController;
use App\Services\HabitLogsServices;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use function PHPUnit\Framework\returnArgument;
Route::get('/get',function(){
    return response()->json('hello');
});
//auth route
Route::post('/register', [UserController::class, 'create']);
Route::post('/login', [UserController::class, 'login']);
//protectede route
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [UserController::class, 'user']);
    Route::post('/logout', [UserController::class, 'logout']);
    //habits routes 
    Route::post('/create', [HabitController::class, 'store']);
    Route::get('/habit', [HabitController::class, 'index']);
    Route::get("/habit/{id}", [HabitController::class, 'show']);
    Route::put("/habit/{id}", [HabitController::class, 'update']);
    Route::delete("/habit/{id}", [HabitController::class, 'delete']);
    //logs routes
    Route::post("/habits/{id}/logs", [LogHabitController::class, 'store']);
    Route::get("/habits/{id}/logs", [LogHabitController::class, 'index']);
    Route::delete('/habits/{id}/stats', [LogHabitController::class, 'delete']);
    Route::get('/habits/{id}/stats', [HabitController::class, 'showStatic']);
    Route::get('stats/overview', [HabitLogsServices::class, 'overview']);

});
//[HabitController::class,'show'])