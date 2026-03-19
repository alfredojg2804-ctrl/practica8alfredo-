<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\Auth\ConfirmPasswordController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CompanyController;

use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PaymentController;

Route::get("/", [ProductController::class, "welcome"])->name("welcome");

// Custom auth routes with better control
Route::get("login", [LoginController::class , "showLoginForm"])->name("login");
Route::post("login", [LoginController::class , "login"]);
Route::match (["get", "post"], "logout", [LoginController::class , "logout"])
    ->name("logout")
    ->middleware(["auth", "security:logout"]);

Route::get("register", [
    RegisterController::class ,
    "showRegistrationForm",
])->name("register");
Route::post("register", [RegisterController::class , "register"]);

Route::get("password/reset", [
    ForgotPasswordController::class ,
    "showLinkRequestForm",
])->name("password.request");
Route::post("password/email", [
    ForgotPasswordController::class ,
    "sendResetLinkEmail",
])->name("password.email");
Route::get("password/reset/{token}", [
    ResetPasswordController::class ,
    "showResetForm",
])->name("password.reset");
Route::post("password/reset", [ResetPasswordController::class , "reset"])->name(
    "password.update",
);
Route::get("password/confirm", [
    ConfirmPasswordController::class ,
    "showConfirmForm",
])->name("password.confirm");
Route::post("password/confirm", [ConfirmPasswordController::class , "confirm"]);

Route::middleware(["auth", "security:auth"])->group(function () {
    Route::get("/home", [HomeController::class , "index"])->name("home");

    // Rutas del carrito
    Route::get('cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('cart/add/{productId}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('cart/update/{productId}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('cart/remove/{productId}', [CartController::class, 'remove'])->name('cart.remove');

    // Rutas de checkout y pagos
    Route::get('checkout', [PaymentController::class, 'showCheckout'])->name('payments.checkout');
    Route::post('checkout', [PaymentController::class, 'process'])->name('payments.process');
    Route::get('checkout/success/{payment}', [PaymentController::class, 'success'])->name('payments.success');
    Route::get('checkout/cancel/{payment}', [PaymentController::class, 'cancel'])->name('payments.cancel');
    Route::get('checkout/paypal/return/{payment}', [PaymentController::class, 'paypalReturn'])->name('payments.paypal.return');
    Route::get('checkout/receipt/{payment}', [PaymentController::class, 'receipt'])->name('payments.receipt');
    Route::get('checkout/receipt/{payment}/pdf', [PaymentController::class, 'receiptPdf'])->name('payments.receipt.pdf');
    Route::get('checkout/receipt/{payment}/print-escpos', [PaymentController::class, 'receiptEscpos'])->name('payments.receipt.escpos');
    Route::get('history', [PaymentController::class, 'history'])->name('payments.history');

    // Rutas de productos
    Route::resource("products", ProductController::class)->except([
        "show",
        "update",
    ]);
    Route::get("productos", [ProductController::class , "index"])->name(
        "productos.index",
    );
    Route::get("productos/agregar", [ProductController::class , "create"])->name(
        "productos.create",
    );
    Route::get("products/data", [ProductController::class , "dataTable"])->name(
        "products.data",
    );
    Route::get("products/{product}/download-image", [
        ProductController::class ,
        "downloadImage",
    ])->name("products.download-image");

    // Rutas de empresas
    Route::resource('companies', CompanyController::class)->except(['show', 'update']);
    Route::get('companies/data', [CompanyController::class , 'dataTable'])->name('companies.data');

    // Rutas de usuarios (Solo Admin)
    Route::middleware(["role:admin"])->group(function () {
            Route::resource("users", UserController::class)->except([
                "show",
                "update",
            ]);
            Route::get("users/data", [UserController::class , "dataTable"])->name(
                "users.data",
            );
            Route::get("users/{user}/download-avatar", [
                UserController::class ,
                "downloadAvatar",
            ])->name("users.download-avatar");
        }
        );
    });
