<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FrutasController;
Route::get("/", function(){
    return view("login");
});
Route::get("/dashboard", function(){
    return view("dash");
});
Route::get('/login', function () {
    return response()->json([
        'message' => 'Faça login via POST /login'
    ]);
})->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/frutas', [FrutasController::class, 'index']);
    Route::get('/frutas/{id}', [FrutasController::class, 'show']);
    Route::post('/frutas', [FrutasController::class, 'store']);
    Route::put('/frutas/{id}', [FrutasController::class, 'update']);
    Route::delete('/frutas/{id}', [FrutasController::class, 'destroy']);

});