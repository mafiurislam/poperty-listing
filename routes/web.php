<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

// Public Portal Routes
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/properties', [PublicController::class, 'browse'])->name('properties.browse');
Route::get('/properties/{slug}', [PublicController::class, 'show'])->name('properties.show');
Route::post('/properties/{property}/enquiry', [PublicController::class, 'submitEnquiry'])->name('properties.enquiry');

// Toggle Favorites (Public/Customer)
Route::post('/properties/{id}/favorite', [CustomerController::class, 'toggleFavorite'])->name('properties.favorite');

// Redirect logic for unified /dashboard route
Route::get('/dashboard', [PublicController::class, 'dashboardRedirect'])->middleware(['auth'])->name('dashboard');

// Auth Profile (accessible to all authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Panel Routes
Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Properties Inspection & Verification
    Route::get('/properties/{property}/inspect', [AdminController::class, 'showProperty'])->name('properties.inspect');
    Route::post('/properties/{property}/verify', [AdminController::class, 'verifyProperty'])->name('properties.verify');
    
    // Manage Settings (like QR Code)
    Route::post('/settings/qr-code', [AdminController::class, 'updateQrCode'])->name('settings.qr-code');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    
    // Categories CRUD
    Route::get('/categories', [AdminController::class, 'categoriesIndex'])->name('categories.index');
    Route::post('/categories', [AdminController::class, 'categoriesStore'])->name('categories.store');
    Route::patch('/categories/{category}', [AdminController::class, 'categoriesUpdate'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'categoriesDestroy'])->name('categories.destroy');
});

// Seller Panel Routes
Route::middleware(['auth', 'role:seller'])->prefix('seller')->name('seller.')->group(function () {
    Route::get('/dashboard', [SellerController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [SellerController::class, 'profile'])->name('profile');
    Route::post('/profile/update', [SellerController::class, 'profileUpdate'])->name('profile.update');
    
    // Properties CRUD
    Route::get('/properties/create', [SellerController::class, 'propertyCreate'])->name('properties.create');
    Route::post('/properties', [SellerController::class, 'propertyStore'])->name('properties.store');
    Route::get('/properties/{property}/edit', [SellerController::class, 'propertyEdit'])->name('properties.edit');
    Route::patch('/properties/{property}', [SellerController::class, 'propertyUpdate'])->name('properties.update');
    Route::delete('/properties/{property}', [SellerController::class, 'propertyDestroy'])->name('properties.destroy');
    
    // Property Payments
    Route::get('/properties/{property}/pay', [SellerController::class, 'pay'])->name('properties.pay');
    Route::post('/properties/{property}/pay', [SellerController::class, 'submitPayment'])->name('properties.submit-payment');
    
    // Leads/Enquiries
    Route::get('/leads', [SellerController::class, 'leadsList'])->name('leads.index');
    Route::patch('/leads/{enquiry}/status', [SellerController::class, 'leadsUpdateStatus'])->name('leads.status');
});

require __DIR__.'/auth.php';

// Language Switcher Route
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['en', 'bn'])) {
        session()->put('locale', $locale);
    }
    return redirect()->back();
})->name('locale.switch');
