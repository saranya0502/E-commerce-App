<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\Auth\RegisterController;
use App\Http\Controllers\Web\Auth\LoginController;
use App\Http\Controllers\Web\Auth\UserController;
use App\Http\Controllers\Web\Product\ProductController;
use App\Http\Controllers\Web\Category\MainCategoryController;
use App\Http\Controllers\Web\Category\SubCategoryController;
use App\Http\Controllers\Web\Category\ChildCategoryController;
use App\Http\Controllers\Web\Inventory\InventoryController;
use App\Http\Controllers\Web\Notification\NotificationController;
use App\Http\Controllers\Web\Coupon\CouponController;
use App\Http\Controllers\Web\Cart\CartController;
use App\Http\Controllers\Web\GstHsn\GstController;
use App\Http\Controllers\Web\GstHsn\HsnCodeController;
use App\Http\Controllers\Web\AddressBook\AddressController;
use App\Http\Controllers\Web\Offer\OfferController;


// Redirect root to login
Route::get('/', function() {
    return redirect()->route('login');
});

// Guest routes (register & login)
Route::middleware('guest')->group(function() {
    Route::get('/register', [RegisterController::class, 'showRegister'])->name('register.form');
    Route::post('/register', [RegisterController::class, 'register'])->name('register');

    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit'); 
});

// Logout (authenticated)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Protected routes
Route::middleware('auth')->group(function() {

    // Dashboard
    Route::get('/', [ProductController::class, 'index'])->name('index');

    // Profile
    Route::get('/profile/edit', [UserController::class, 'editProfile'])->name('edit-profile');
    Route::put('/profile/update', [UserController::class, 'updateProfile'])->name('update-profile');

    // Search
    Route::get('/search', [ProductController::class, 'search'])->name('search');

    // Main Category
    Route::resource('maincategory', MainCategoryController::class);
    Route::patch('/maincategory/{id}/toggle', [MainCategoryController::class, 'toggleStatus'])->name('maincategory.toggle');

    // Sub Category
    Route::resource('subcategory', SubCategoryController::class);
    Route::patch('/subcategory/{id}/toggle', [SubCategoryController::class, 'SubtoggleStatus'])->name('subcategory.toggle');

    // Child Category
    Route::resource('childcategory', ChildCategoryController::class);
    Route::patch('/childcategory/{id}/toggle', [ChildCategoryController::class, 'ChildtoggleStatus'])->name('childcategory.toggle');


    /* PRODUCT ROUTES */
Route::get('/product/table',            [ProductController::class, 'table'])->name('product.table');
Route::get('/product/create',           [ProductController::class, 'create'])->name('product.create');
Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
Route::get('/product/edit/{id}',        [ProductController::class, 'edit'])->name('product.edit');
Route::put('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');
Route::get('/product/view/{id}',        [ProductController::class, 'view'])->name('product.view');
Route::delete('/product/delete/{id}',   [ProductController::class, 'destroy'])->name('product.destroy');
Route::patch('/product/{id}/toggle', [ProductController::class, 'toggleStatus'])->name('product.toggle');

/* INVENTORY ROUTES */
Route::get('/inventory/table',  [InventoryController::class, 'index'])->name('inventory.table');
Route::get('/inventory/create',           [InventoryController::class, 'create'])->name('inventory.create');
Route::post('/inventory/store', [InventoryController::class, 'store'])->name('inventory.store');
Route::get('/inventory/edit/{id}',        [InventoryController::class, 'edit'])->name('inventory.edit');
Route::put('/inventory/update/{id}', [InventoryController::class, 'update'])->name('inventory.update');
Route::delete('/inventory/delete/{id}',   [InventoryController::class, 'destroy'])->name('inventory.destroy');
Route::get('/inventory/view/{id}',        [InventoryController::class, 'view'])->name('inventory.view');

/*Notifications Routes */
Route::get('/notifications/table', [NotificationController::class, 'index'])->name('notifications.table');
Route::get('/notifications/admin', [NotificationController::class, 'adminNotifications'])->name('notifications.admin');
Route::get('/notifications/create', [NotificationController::class, 'create'])->name('notifications.create');
Route::post('/notifications/store', [NotificationController::class, 'store'])->name('notifications.store');
Route::get('/notifications/{notification}/edit', [NotificationController::class, 'edit'])->name('notifications.edit');
Route::put('/notifications/{notification}', [NotificationController::class, 'update'])->name('notifications.update');
Route::get('/notifications/{notification}', [NotificationController::class, 'show'])->name('notifications.view');
Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
Route::post('/notifications/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.markRead');
Route::post('/send-to-all', [NotificationController::class, 'sendToAll'])->name('notifications.sendToAll');

/*Coupon & Discount Routes */

Route::get('/coupon/table',            [CouponController::class, 'table'])->name('coupon.table');
Route::get('/coupon/create',[CouponController::class, 'create'])->name('coupon.create');
Route::post('/coupon/store', [CouponController::class, 'store'])->name('coupon.store');
Route::patch('/coupon/{id}/toggle', [CouponController::class, 'toggleStatus'])->name('coupon.toggle');
Route::get('/coupon/edit/{id}',        [CouponController::class, 'edit'])->name('coupon.edit');
Route::put('/coupon/update/{id}', [CouponController::class, 'update'])->name('coupon.update');
Route::get('/coupon/view/{id}',        [CouponController::class, 'view'])->name('coupon.view');
Route::delete('/coupon/delete/{id}',   [CouponController::class, 'delete'])->name('coupon.delete');

/* Customer Routes*/ 

Route::get('/customerRegister', [RegisterController::class, 'customerRegister'])->name('customerRegister');
Route::get('/customer',[RegisterController::class,'customer'])->name('customer');
Route::post('/customerRegister', [RegisterController::class, 'store'])->name('store');
Route::get('/customer/delete/{id}', [RegisterController::class, 'deleteCustomer'])->name('customer.delete');
Route::patch('/customer/{id}/toggle', [RegisterController::class, 'toggleStatus'])->name('customer.toggleStatus');
Route::get('/customer/view/{id}', [RegisterController::class, 'customerView'])->name('customerView');

/* Cart Routes */ 
Route::get('/cart/create',[CartController::class,'create'])->name('cart.create');
Route::post('/cart/store',[CartController::class,'store'])->name('cart.store');
Route::get('/cart/table', [CartController::class, 'table'])->name('cart.table');
Route::patch('/cart/{id}/toggle', [CartController::class, 'toggleStatus'])->name('cart.toggle');
Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/delete/{id}', [CartController::class, 'delete'])->name('cart.delete');
Route::get('/cart/view/{id}',        [CartController::class, 'view'])->name('cart.view');

/* GST & HsnCode Settings Routes */ 
    Route::get('/gsthsn/table', [GstController::class, 'table'])->name('gsthsn.table');
    Route::get('/gsthsn/create', [GstController::class, 'create'])->name('gsthsn.create');
    Route::post('/gsthsn/store', [GstController::class, 'store'])->name('gsthsn.store');
    Route::get('/gsthsn/edit/{id}', [GstController::class, 'edit'])->name('gsthsn.edit');
    Route::post('/gsthsn/update/{id}', [GstController::class, 'update'])->name('gsthsn.update');
    Route::delete('/gsthsn/delete/{id}', [GstController::class, 'destroy'])->name('gsthsn.delete');
    /*Hsn*/ 
    Route::get('/hsncode/table', [HsnCodeController::class, 'table'])->name('hsncode.table');     
    Route::get('/hsncode/create', [HsnCodeController::class, 'create'])->name('hsncode.create'); 
    Route::post('/hsncode/store', [HsnCodeController::class, 'store'])->name('hsncode.store');   
    Route::get('/hsncode/edit/{id}', [HsnCodeController::class, 'edit'])->name('hsncode.edit');  
    Route::post('/hsncode/update/{id}', [HsnCodeController::class, 'update'])->name('hsncode.update'); 
    Route::delete('/hsncode/delete/{id}', [HsnCodeController::class, 'destroy'])->name('hsncode.delete');
    Route::patch('/hsncode/{id}/toggle', [HsnCodeController::class, 'toggleStatus'])->name('hsncode.toggle'); 
    Route::get('/hsncode/view/{id}', [HsnCodeController::class, 'view'])->name('hsncode.view');

     /*AddressBook*/ 
     Route::get('/addressbook/table', [AddressController::class, 'table'])->name('addressbook.table');
    Route::get('/addressbook/create', [AddressController::class, 'create'])->name('addressbook.create');
    Route::post('/addressbook/store', [AddressController::class, 'store'])->name('addressbook.store');
    Route::get('/addressbook/edit/{id}', [AddressController::class, 'edit'])->name('addressbook.edit');
    Route::patch('/addressbook/{id}/toggle', [AddressController::class, 'toggleStatus'])->name('addressbook.toggle'); 
    Route::post('/addressbook/update/{id}', [AddressController::class, 'update'])->name('addressbook.update');
    Route::get('/addressbook/delete/{id}', [AddressController::class, 'destroy'])->name('addressbook.destroy');
    Route::get('/addressbook/view/{id}', [AddressController::class, 'view'])->name('addressbook.view');
    
    /*Offer*/ 
    Route::get('/offer/table', [OfferController::class, 'table'])->name('offer.table');
    Route::get('/offer/create', [OfferController::class, 'create'])->name('offer.create');
    Route::post('/offer/store', [OfferController::class, 'store'])->name('offer.store');
    Route::get('/offer/edit/{id}', [OfferController::class, 'edit'])->name('offer.edit');
    Route::patch('/offer/{id}/toggle', [OfferController::class, 'toggleStatus'])->name('offer.toggle'); 
    Route::post('/offer/update/{id}', [OfferController::class, 'update'])->name('offer.update');
    Route::post('/offer/delete/{id}', [OfferController::class, 'destroy'])->name('offer.delete');
    Route::get('/offer/view/{id}', [OfferController::class, 'show'])->name('offer.show');

});
