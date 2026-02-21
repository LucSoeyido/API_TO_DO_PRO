<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

// Utiliser le groupe api avec Sanctum

Route::post('/register', [AuthController::class, 'register'])->middleware('custom_throttle:5,60,foo');
Route::post('/login', [AuthController::class, 'login'])->middleware('custom_throttle:5,60,foo');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
});
Route::get('/all_tache','TacheController@index');
Route::post('/create_tache','TacheController@store');
Route::put('/updateStatut/{id}','TacheController@updateStatut');
Route::delete('/deleteTache/{id}','TacheController@destroy');
Route::put('/update_tache/{id}','TacheController@update');
Route::get('/encoursTache','TacheController@encoursTache');
Route::get('/end_tache','TacheController@endTache');
