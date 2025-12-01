<?php
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\NotificationApiController;
use App\Http\Controllers\Api\RegisterController;
use App\Helpers\NotificationHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\API\CouponApiController;
use App\Http\Controllers\API\AddressbookApiController;
use App\Http\Controllers\API\OfferApiController;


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
Route::post('/customers/login', [RegisterController::class, 'login']);
Route::post('/customers/register', [RegisterController::class, 'customerRegister']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/customers', [RegisterController::class, 'customer']);
    Route::get('/customers/{id}', [RegisterController::class, 'customerView']);
    Route::delete('/customers/{id}', [RegisterController::class, 'deleteCustomer']);
    Route::patch('/customers/{id}/toggle', [RegisterController::class, 'toggleStatus']);
    Route::post('/customers/profile/update', [RegisterController::class, 'profileUpdate']);
    Route::post('/customers/logout', [RegisterController::class, 'logout']);
});


Route::get('/main-category', [CategoryApiController::class, 'getMainCategory']);
Route::get('/sub-category/{main_id}', [CategoryApiController::class, 'getSubCategory']);
Route::get('/child-category/{main_id}/{sub_id}', [CategoryApiController::class, 'getChildCategory']);

// Product API Routes
// Get all products
Route::get('/products', [ProductApiController::class, 'allProducts']);
Route::get('/products/category', [ProductApiController::class, 'productsByCategory']);
Route::get('/products/{id}', [ProductApiController::class, 'singleProduct']);
Route::get('/featured-products', [ProductApiController::class, 'featuredProducts']);

// Coupon API Routes
Route::middleware('auth:sanctum')->prefix('coupon')->group(function () {

    Route::get('/', [CouponApiController::class, 'index']);
    Route::get('/{id}', [CouponApiController::class, 'show']);
    Route::delete('/delete/{id}', [CouponApiController::class, 'destroy']);
    Route::post('/apply',[CouponApiController::class,'applyCoupon']);
    Route::post('/remove', [CouponApiController::class, 'removeCoupon']);
});


Route::get('/main-category', [CategoryApiController::class, 'getMainCategory']);
Route::get('/sub-category/{main_id}', [CategoryApiController::class, 'getSubCategory']);
Route::get('/child-category/{main_id}/{sub_id}', [CategoryApiController::class, 'getChildCategory']);

Route::get('/category/products', [CategoryApiController::class, 'getCategoryProducts']);

// Product API Routes
// Get all products
Route::get('/products', [ProductApiController::class, 'allProducts']);
Route::get('/products/category', [ProductApiController::class, 'productsByCategory']);
Route::get('/products/{id}', [ProductApiController::class, 'singleProduct']);
Route::get('/featured-products', [ProductApiController::class, 'featuredProducts']);


//Notifications API Routes
Route::get('/notifications/{userId}', [NotificationApiController::class, 'index']);
Route::post('/notifications', [NotificationApiController::class, 'store']);
Route::put('/notifications/{id}/mark-read', [NotificationApiController::class, 'markRead']);
Route::post('notifications/mark-all-read/{userId}', [NotificationApiController::class, 'markAllRead']);
Route::get('notifications/unread/{userId}', [NotificationApiController::class, 'unread']);
Route::delete('/notifications/{id}', [NotificationApiController::class, 'destroy']);
Route::get('notifications', [NotificationApiController::class, 'getNotifications']);



// Address Book API Routes

Route::middleware(['auth:sanctum'])->group(function () {

Route::get('/addresses', [AddressbookApiController::class, 'index']);
Route::post('/addresses', [AddressbookApiController::class, 'store']);
Route::get('/addresses/{id}', [AddressbookApiController::class, 'show']);
Route::put('/addresses/{id}', [AddressbookApiController::class, 'update']);
Route::delete('/addresses/{id}', [AddressbookApiController::class, 'destroy']); 
Route::get('/customer/addresses', [AddressbookApiController::class, 'customerAddress']);
// Route::get('/customer/{id}/addresses', [AddressbookApiController::class, 'customerAddress']);
});

Route::middleware('auth:sanctum')->group(function () {

    Route::get('offers', [OfferApiController::class, 'index']);
    Route::get('offers/{id}', [OfferApiController::class, 'show']);
    Route::delete('offers/{id}', [OfferApiController::class, 'destroy']);

});


