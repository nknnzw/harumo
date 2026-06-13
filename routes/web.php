<?php

use Illuminate\Support\Facades\Route;
use Idev\EasyAdmin\app\Http\Controllers\AuthController;
use Idev\EasyAdmin\app\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;

Route::get('/login', function () {
    return view('frontend.login');
})->name('login.form');

Route::get('/login', function () {
    return view('easyadmin::auth.login');
})->name('login.form');

Route::post('/login', [AuthController::class, 'authenticate'])->name('login');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


Route::group(['middleware' => ['web', 'auth']], function () {
    Route::resource('product', ProductController::class);
    Route::get('product-api', [ProductController::class, 'indexApi'])->name('product.listapi');
    Route::get('product-export-pdf-default', [ProductController::class, 'exportPdf'])->name('product.export-pdf-default');
    Route::get('product-export-excel-default', [ProductController::class, 'exportExcel'])->name('product.export-excel-default');
    Route::post('product-import-excel-default', [ProductController::class, 'importExcel'])->name('product.import-excel-default');
});