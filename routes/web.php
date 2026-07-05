<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CartController;

/*
|--------------------------------------------------------------------------
| Web Routes — Hudson Brothers Ltd
|--------------------------------------------------------------------------
| All routes are named. CSRF protection is enforced on all POST routes
| via Laravel's default VerifyCsrfToken middleware.
|--------------------------------------------------------------------------
*/

/* =====================================================
   STATIC PAGES
   ===================================================== */

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/quality-control', [PageController::class, 'quality'])->name('quality');
Route::get('/certified-products', [PageController::class, 'certified'])->name('certified');
Route::get('/product-list', [PageController::class, 'products'])->name('products');
Route::get('/health-safety', [PageController::class, 'safety'])->name('safety');
Route::get('/our-fleet', [PageController::class, 'fleet'])->name('fleet');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/news', [PageController::class, 'news'])->name('news');
Route::get('/certs', [PageController::class, 'certs'])->name('certs');
Route::get('/privacy-policy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/cookie-policy', [PageController::class, 'cookies'])->name('cookies');

/* =====================================================
   CONTACT FORM
   Rate limited: 5 submissions per minute per IP
   ===================================================== */

Route::get('/contact', [ContactController::class, 'show'])->name('contact');

Route::post('/contact', [ContactController::class, 'submit'])
    ->name('contact.submit')
    ->middleware('throttle:contact');

/* =====================================================
   CART (Session-based, quote flow)
   ===================================================== */

Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

Route::middleware('throttle:60,1')->group(function () {
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update', [CartController::class, 'update'])->name('cart.update');
    Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');
    Route::post('/cart/enquire', [CartController::class, 'enquire'])->name('cart.enquire');
});

/* =====================================================
   FALLBACK — 404
   ===================================================== */
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
