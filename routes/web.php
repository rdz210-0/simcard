<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Mail;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/products/{slug}', [CatalogController::class, 'show'])->name('products.show');
Route::middleware(['auth'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/shipping', [CheckoutController::class, 'shippingCost'])->name('checkout.shipping');
    Route::post('/checkout/confirm', [CheckoutController::class, 'confirm'])->name('checkout.confirm');
    Route::get(
        '/payment/{order}',
        [PaymentController::class, 'index']
    )->name('payment.show');

    Route::post(
        '/payment/{order}',
        [PaymentController::class, 'pay']
    )->name('payment.pay');
    Route::get('/invoice/{order}', [InvoiceController::class, 'index'])->name('invoice');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/address', [ProfileController::class, 'address'])->name('profile.address');
    Route::post('/profile/address', [ProfileController::class, 'storeAddress'])->name('profile.address.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
});

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::get('/login', function () {
    return view('login');
})->name('login');
Route::post('/login', [LoginController::class, 'authenticate'])->name('login.submit');

Route::get('/verify', [OtpController::class, 'index'])->name('verify');
Route::post('/verify', [OtpController::class, 'verify'])->name('verify.submit');
Route::post('/otp/resend', [OtpController::class, 'resend'])->name('otp.resend');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');
Route::get('/test-mail', function () {
    Mail::raw('Tes kirim email dari Laravel', function ($message) {
        $message->to('rafidz1009@gmail.com')
            ->subject('Test Email Gmail SMTP');
    });

    return 'Email terkirim';
});

Route::post('/logout', function () {
    \Illuminate\Support\Facades\Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout');

use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\Admin\PermissionController as AdminPermissionController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

// Admin Routes
Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::resource('products', AdminProductController::class)->names('admin.products');
    Route::resource('customers', AdminCustomerController::class)->only(['index', 'show'])->names('admin.customers');
    Route::resource('orders', AdminOrderController::class)->only(['index', 'show'])->names('admin.orders');
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.update-status');
    Route::resource('roles', AdminRoleController::class)->names('admin.roles');
    Route::resource('permissions', AdminPermissionController::class)->only(['index', 'store', 'destroy'])->names('admin.permissions');
    Route::resource('users', AdminUserController::class)->only(['index', 'edit', 'update'])->names('admin.users');
});
