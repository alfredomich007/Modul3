<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
use App\Http\Controllers\DataController;
use App\Http\Controllers\BukuTamuController;

Route::get('/form', [DataController::class, 'form']);
Route::post('/proses', [DataController::class, 'proses']);


Route::get('/guestbook', [BukuTamuController::class, 'guestbook']); // Menampilkan daftar tamu
Route::get('/guestbookCreate', [BukuTamuController::class, 'guestbookCreate']); // Menampilkan form input
Route::post('/guestbookStore', [BukuTamuController::class, 'guestbookStore']); // Menyimpan data tamu
