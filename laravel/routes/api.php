<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
Route::get('/test', function () {
    return response()->json(['message' => 'API working']);
});


Route::post('/register',[AuthController::class,'register']);
Route::get('/login',[AuthController::class,'login']);

Route::middleware('auth:sunctum')->group(function(){
Route::get('/me',[AuthController::class,'me']);
Route::post('/logout',[AuthController::class,'logout']);

});