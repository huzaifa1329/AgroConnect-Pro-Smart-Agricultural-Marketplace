<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Farmer\DashboardController as FarmerDashboard;
use App\Http\Controllers\Farmer\CropController;
use App\Http\Controllers\Farmer\OrderController as FarmerOrderController;
use App\Http\Controllers\Buyer\DashboardController as BuyerDashboard;
use App\Http\Controllers\Buyer\BrowseController;
use App\Http\Controllers\Buyer\CartController;
use App\Http\Controllers\Buyer\CheckoutController;
use App\Http\Controllers\Buyer\OrderController as BuyerOrderController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CropController as AdminCropController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;

// Landing
Route::get('/', fn() => view('welcome'));

// AUTH
Route::get('/login',     [AuthController::class,'showLogin'])->name('login');
Route::post('/login',    [AuthController::class,'login'])->name('login.post');
Route::get('/register',  [AuthController::class,'showRegister'])->name('register');
Route::post('/register', [AuthController::class,'register'])->name('register.post');
Route::post('/logout',   [AuthController::class,'logout'])->name('logout');
Route::get('/admin/login',  [AuthController::class,'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class,'adminLogin'])->name('admin.login.post');

// FARMER
Route::middleware(['auth','role:farmer'])->prefix('farmer')->name('farmer.')->group(function () {
    Route::get('/dashboard',          [FarmerDashboard::class,'index'])->name('dashboard');
    Route::get('/crops',              [CropController::class,'index'])->name('crops');
    Route::get('/crops/add',          [CropController::class,'create'])->name('crops.create');
    Route::post('/crops',             [CropController::class,'store'])->name('crops.store');
    Route::get('/crops/{crop}/edit',  [CropController::class,'edit'])->name('crops.edit');
    Route::put('/crops/{crop}',       [CropController::class,'update'])->name('crops.update');
    Route::delete('/crops/{crop}',    [CropController::class,'destroy'])->name('crops.destroy');
    Route::get('/orders',             [FarmerOrderController::class,'index'])->name('orders');
});

// BUYER
Route::middleware(['auth','role:buyer'])->prefix('buyer')->name('buyer.')->group(function () {
    Route::get('/dashboard',           [BuyerDashboard::class,'index'])->name('dashboard');
    Route::get('/browse',              [BrowseController::class,'index'])->name('browse');
    Route::get('/browse/search',       [BrowseController::class,'search'])->name('browse.search');
    Route::get('/cart',                [CartController::class,'index'])->name('cart');
    Route::post('/cart/add',           [CartController::class,'add'])->name('cart.add');
    Route::post('/cart/update',        [CartController::class,'update'])->name('cart.update');
    Route::post('/cart/remove',        [CartController::class,'remove'])->name('cart.remove');
    Route::get('/checkout',            [CheckoutController::class,'index'])->name('checkout');
    Route::post('/checkout',           [CheckoutController::class,'store'])->name('checkout.store');
    Route::get('/orders',              [BuyerOrderController::class,'index'])->name('orders');
    // Put confirm BEFORE {order}
Route::get('/orders/confirm/{id}', [BuyerOrderController::class,'confirm'])->name('orders.confirm');
Route::get('/orders/{order}',      [BuyerOrderController::class,'show'])->name('orders.show');
});

// ADMIN
Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard',             [AdminDashboard::class,'index'])->name('dashboard');
    Route::get('/users',                 [UserController::class,'index'])->name('users');
    Route::get('/users/toggle/{user}',   [UserController::class,'toggle'])->name('users.toggle');
    Route::delete('/users/{user}',       [UserController::class,'destroy'])->name('users.destroy');
    Route::get('/crops',                 [AdminCropController::class,'index'])->name('crops');
    Route::delete('/crops/{crop}',       [AdminCropController::class,'destroy'])->name('crops.destroy');
    Route::get('/orders',                [AdminOrderController::class,'index'])->name('orders');
    Route::put('/orders/{order}',        [AdminOrderController::class,'update'])->name('orders.update');
});
