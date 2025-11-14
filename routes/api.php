<?php
use App\Http\Controllers\Api\CategoryApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::get('/main-category', [CategoryApiController::class, 'getMainCategory']);
Route::get('/sub-category/{main_id}', [CategoryApiController::class, 'getSubCategory']);
Route::get('/child-category/{main_id}/{sub_id}', [CategoryApiController::class, 'getChildCategory']);