<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StoreController;
use App\Http\Controllers\AccessController;
use App\Http\Controllers\PlacesController;
use App\Http\Controllers\CheckoutController;

// Route::get('/', function () { return view('welcome'); });

Route::get('/', [StoreController::class, 'home'])->name('store.home');

Route::get('/c/{category_name?}', [StoreController::class, 'categories'])->name('store.categories');
Route::get('/p/{product_name?}', [StoreController::class, 'product'])->name('store.product');


Route::get('/c/{cat}/{text}', [StoreController::class, 'searching'])->name('store.searching');


Route::post('/store/cart', [StoreController::class, 'assignCart'])->name('store.cart.assign');
Route::post('/store/cart/subadd', [StoreController::class, 'subOrAdd'])->name('store.cart.subadd'); // Sumar/restar cantidades del carrito
Route::post('/store/cart/sync', [StoreController::class, 'syncCart'])->name('store.cart.sync');

// Request Checkout

Route::prefix('checkout')->group(function () {

    Route::get('/', [CheckoutController::class, 'checkout'])->name('store.checkout');

    // Checkout - Step 2
    Route::post('/confirm', [CheckoutController::class, 'confirm'])->name('checkout.confirm'); // Step
    
    // Checkout - Step 3
    Route::post('/shipping', [CheckoutController::class, 'shipping'])->name('checkout.shipping'); // Step
    
    Route::post('/use/address', [CheckoutController::class, 'useAddress'])->name('checkout.use.address'); // Usar una direccion existente
    
    // Checkout - Step 4
    Route::post('/billing', [CheckoutController::class, 'billing'])->name('checkout.billing'); // Step



});

Route::post('/store/checkout/control', [StoreController::class, 'checkoutFlow'])->name('store.checkout.control');



Route::get('/check/{email}', [AccessController::class, 'checkEmail'])->name('store.check.email');
Route::post('/store/register', [AccessController::class, 'register'])->name('store.register');
Route::post('/store/login', [AccessController::class, 'login'])->name('store.login');
Route::get('/store/logout', [AccessController::class, 'logout'])->name('store.logout');

// Request Places
Route::post('/places/department', [PlacesController::class, 'department'])->name('places.department');
Route::post('/places/city', [PlacesController::class, 'city'])->name('places.city');
Route::post('/places/location', [PlacesController::class, 'location'])->name('places.location');


// Route::get('/auth', [AccessController::class, 'auth'])->name('auth');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
