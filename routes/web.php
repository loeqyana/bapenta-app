<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/utama', function () {
    return view('utama');
});

Route::get('/formahram', function () {
    return view('formahram');
});

Route::get('/formkunjungan', function () {
    return view('formkunjungan');
});

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/admin', function () {
    return view('admin');
});

Route::get('/datamahram', function () {
    $datamahram = Post::latest();

    if (request('search')) {
        $datamahram->where('ID', 'nama_ortu', 'hubungan', 'nama_mahasiswi', 'prodi', '%' . request('search') . '%' ) ;
    }
    return view('datamahram', ['ID', 'nama_ortu', 'hubungan', 'nama_mahasiswi', 'prodi' => 'Blog', 'datamahram' => $datamahram->get()]);
});

use App\Http\Controllers\DatamahramController;
Route::get('/datamahram', [DatamahramController::class, 'index'])->middleware('auth');
Route::get('/admin/mahram/approve/{id}/{status}', [DatamahramController::class, 'updateApproval'])->name('mahram.approve');

use App\Http\Controllers\FormahramController;
Route::post('/formmahram', [FormahramController::class, 'store'])->name('form.submit');
Route::get('/formahram', [FormahramController::class, 'index'])->name('user.form');
Route::get('/cetak/{id}', [FormahramController::class, 'showCard'])->name('user.cetak');

use App\Http\Controllers\FormkunjunganController;
Route::post('/formkunjungan', [FormkunjunganController::class, 'store'])->name('submit.form');

use App\Http\Controllers\LoginController;

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

use App\Http\Controllers\RegisterController;
Route::get('/register', [RegisterController::class, 'showLoginForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register');
Route::get('/get_public_key', [RegisterController::class, 'getPublicKey']);

