<?php

use App\Http\Controllers\AdminContentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminMarketplaceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CvController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MarketplaceController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// ---------- Public pages ----------
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/services/{slug}', [PageController::class, 'serviceDetail'])->name('services.show');
Route::get('/portfolio', [PageController::class, 'portfolio'])->name('portfolio');
Route::get('/portfolio/{slug}', [PageController::class, 'projectDetail'])->name('portfolio.show');
Route::get('/learn', [PageController::class, 'learn'])->name('learn');
Route::get('/learn/{slug}', [PageController::class, 'learnDetail'])->name('learn.show');
Route::get('/community', [PageController::class, 'community'])->name('community');
Route::get('/team', [PageController::class, 'team'])->name('team');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::post('/newsletter', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
Route::get('/search', [PageController::class, 'search'])->name('search');

// ---------- Marketplace ----------
Route::get('/marketplace', [MarketplaceController::class, 'index'])->name('marketplace');
Route::get('/marketplace/product/{slug}', [MarketplaceController::class, 'product'])->name('marketplace.product');
Route::get('/marketplace/cart', [MarketplaceController::class, 'cart'])->name('marketplace.cart');
Route::post('/marketplace/cart', [MarketplaceController::class, 'addToCart'])->name('marketplace.cart.add');
Route::post('/marketplace/cart/update', [MarketplaceController::class, 'updateCart'])->name('marketplace.cart.update');
Route::delete('/marketplace/cart/{product}', [MarketplaceController::class, 'removeFromCart'])->name('marketplace.cart.remove');
Route::get('/marketplace/checkout', [MarketplaceController::class, 'checkout'])->name('marketplace.checkout');
Route::post('/marketplace/checkout', [MarketplaceController::class, 'placeOrder'])->name('marketplace.checkout.place');
Route::get('/marketplace/paystack/callback', [MarketplaceController::class, 'paystackCallback'])->name('marketplace.paystack.callback');
Route::post('/marketplace/paystack/webhook', [MarketplaceController::class, 'paystackWebhook'])->name('marketplace.paystack.webhook');
Route::get('/marketplace/order/{orderNumber}', [MarketplaceController::class, 'order'])->name('marketplace.order');

// ---------- Public CV ----------
Route::get('/cv/{username}', [CvController::class, 'show'])->name('cv.show');
Route::get('/cv/{username}/download', [CvController::class, 'download'])->name('cv.download');

// ---------- Auth ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.attempt');
    Route::get('/join', [AuthController::class, 'showRegister'])->name('join');
    Route::post('/join', [AuthController::class, 'register'])->name('join.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- Member dashboard ----------
Route::middleware('auth')->prefix('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [DashboardController::class, 'editProfile'])->name('dashboard.profile');
    Route::put('/profile', [DashboardController::class, 'updateProfile'])->name('dashboard.profile.update');
    Route::get('/cv', [DashboardController::class, 'editCv'])->name('dashboard.cv');
    Route::get('/cv/preview', [CvController::class, 'preview'])->name('dashboard.cv.preview');
    Route::post('/cv/experience', [DashboardController::class, 'storeExperience'])->name('dashboard.cv.experience');
    Route::post('/cv/education', [DashboardController::class, 'storeEducation'])->name('dashboard.cv.education');
    Route::post('/cv/certification', [DashboardController::class, 'storeCertification'])->name('dashboard.cv.certification');
    Route::delete('/cv/experience/{experience}', [DashboardController::class, 'destroyExperience'])->name('dashboard.cv.experience.delete');
    Route::delete('/cv/education/{education}', [DashboardController::class, 'destroyEducation'])->name('dashboard.cv.education.delete');
    Route::delete('/cv/certification/{certification}', [DashboardController::class, 'destroyCertification'])->name('dashboard.cv.certification.delete');
    Route::get('/cv/download', [CvController::class, 'download'])->name('dashboard.cv.download');
    Route::post('/cv/ai', [DashboardController::class, 'generateCvContent'])->name('dashboard.cv.ai');
    Route::put('/cv/skills', [DashboardController::class, 'updateSkills'])->name('dashboard.cv.skills');
});

// ---------- Admin panel ----------
Route::middleware(['auth', App\Http\Middleware\EnsureAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::put('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
        Route::get('/mail', [AdminController::class, 'mailForm'])->name('mail');
        Route::post('/mail', [AdminController::class, 'sendBulkMail'])->name('mail.send');

        // Marketplace admin
        Route::get('/content/{resource}', [AdminContentController::class, 'index'])->name('resource.index');
        Route::get('/content/{resource}/create', [AdminContentController::class, 'create'])->name('resource.create');
        Route::post('/content/{resource}', [AdminContentController::class, 'store'])->name('resource.store');
        Route::get('/content/{resource}/{id}/edit', [AdminContentController::class, 'edit'])->name('resource.edit');
        Route::put('/content/{resource}/{id}', [AdminContentController::class, 'update'])->name('resource.update');
        Route::delete('/content/{resource}/{id}', [AdminContentController::class, 'destroy'])->name('resource.destroy');
        Route::get('/marketplace', [AdminMarketplaceController::class, 'dashboard'])->name('marketplace.dashboard');
        Route::get('/marketplace/categories', [AdminMarketplaceController::class, 'categories'])->name('marketplace.categories');
        Route::post('/marketplace/categories', [AdminMarketplaceController::class, 'storeCategory'])->name('marketplace.categories.store');
        Route::put('/marketplace/categories/{category}', [AdminMarketplaceController::class, 'updateCategory'])->name('marketplace.categories.update');
        Route::delete('/marketplace/categories/{category}', [AdminMarketplaceController::class, 'destroyCategory'])->name('marketplace.categories.destroy');
        Route::get('/marketplace/products', [AdminMarketplaceController::class, 'products'])->name('marketplace.products');
        Route::post('/marketplace/products', [AdminMarketplaceController::class, 'storeProduct'])->name('marketplace.products.store');
        Route::put('/marketplace/products/{product}', [AdminMarketplaceController::class, 'updateProduct'])->name('marketplace.products.update');
        Route::delete('/marketplace/products/{product}', [AdminMarketplaceController::class, 'destroyProduct'])->name('marketplace.products.destroy');
        Route::get('/marketplace/shipping', [AdminMarketplaceController::class, 'shippingRates'])->name('marketplace.shipping');
        Route::post('/marketplace/shipping', [AdminMarketplaceController::class, 'storeShippingRate'])->name('marketplace.shipping.store');
        Route::put('/marketplace/shipping/{shippingRate}', [AdminMarketplaceController::class, 'updateShippingRate'])->name('marketplace.shipping.update');
        Route::delete('/marketplace/shipping/{shippingRate}', [AdminMarketplaceController::class, 'destroyShippingRate'])->name('marketplace.shipping.destroy');
        Route::get('/marketplace/orders', [AdminMarketplaceController::class, 'orders'])->name('marketplace.orders');
        Route::get('/marketplace/orders/{order}', [AdminMarketplaceController::class, 'order'])->name('marketplace.orders.show');
        Route::put('/marketplace/orders/{order}', [AdminMarketplaceController::class, 'updateOrder'])->name('marketplace.orders.update');

        Route::get('/{resource}', [AdminController::class, 'index'])->name('resource.index');
        Route::get('/{resource}/create', [AdminController::class, 'create'])->name('resource.create');
        Route::post('/{resource}', [AdminController::class, 'store'])->name('resource.store');
        Route::get('/{resource}/{id}/edit', [AdminController::class, 'edit'])->name('resource.edit');
        Route::put('/{resource}/{id}', [AdminController::class, 'update'])->name('resource.update');
        Route::delete('/{resource}/{id}', [AdminController::class, 'destroy'])->name('resource.destroy');
    });

require __DIR__.'/auth-redirects.php';
