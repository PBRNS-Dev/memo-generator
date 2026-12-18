<?php

use App\Http\Controllers\MemoController;
use App\Livewire\Auth\Login;
use App\Livewire\MemoRegister;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', MemoRegister::class)->name('dashboard');

    Route::get('/admin/users', MemoRegister::class)->name('admin.users');

    Route::get('/memos/{memo}/print', [MemoController::class, 'print'])
        ->name('memos.print');
});