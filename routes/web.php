<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

// ✅ User dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// ✅ Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ✅ Customer section
Route::middleware(['auth'])->group(function () {
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
});

// ✅ Order section
Route::middleware(['auth'])->group(function () {
    Route::resource('orders', OrderController::class);

    Route::patch('/orders/{order}/mark-done', [OrderController::class, 'markDone'])
        ->name('orders.markDone');
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');
});

// ✅ Admin dashboard (only accessible by admin role)
Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/dashboard', [App\Http\Controllers\AdminController::class, 'index'])
        ->name('admin.dashboard');
});
// Admin charts page
Route::middleware(['auth', 'isAdmin'])->group(function () {
    Route::get('/admin/charts', function () {
        return view('admin.charts');
    })->name('admin.charts');

    Route::get('/admin/staffs', function () {
        return view('admin.staffs');
    })->name('view.admin.staffs');

     Route::get('/admin/customers', function () {
        return view('admin.customers');
    })->name('view.admin.customers');

 Route::get('/admin/pricing', function () {
        return view('admin.pricing');
    })->name('view.admin.pricing');
});



Route::get('/login', function () {
    return view('login');
})->name('login');

require __DIR__.'/auth.php';
