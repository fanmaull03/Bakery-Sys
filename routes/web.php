<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\RoleRedirect;

Route::get('/', fn() => view('welcome'));
Route::get('/login', fn() => redirect('/admin/login'))->name('login');

Route::get('/admin', function () {
    if (!\Illuminate\Support\Facades\Auth::check())
        return redirect('/admin/login');
    return redirect('/admin/admin-home');
})->middleware([RoleRedirect::class]);

Route::get('/produksi', function () {
    if (!\Illuminate\Support\Facades\Auth::check())
        return redirect('/produksi/login');
    return redirect('/produksi/dashboard');
})->middleware([RoleRedirect::class]);

// Gate root /kasir: redirect ke Filament POS page
Route::get('/kasir', function () {
    if (!\Illuminate\Support\Facades\Auth::check())
        return redirect('/kasir/login');
    return redirect('/kasir/kasir-p-o-s'); // Route yang sebenarnya dari Filament
})->middleware([RoleRedirect::class]);

// Alias untuk /kasir/dashboard -> redirect ke route Filament sebenarnya
Route::get('/kasir/dashboard', function () {
    return redirect('/kasir/kasir-p-o-s');
})->middleware(['auth', RoleRedirect::class]);
