<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\ContactController;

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

Route::get('/contacts', [ContactController::class, 'index']);
Route::get('/', [ContactController::class, 'index']);
Route::get('/contacts/edit/{contact}', [ContactController::class, 'edit'])->name('contacts.edit');
Route::put('/contacts/edit/{contact}', [ContactController::class, 'update'])->name('contacts.update');
Route::get('/contacts/create', [ContactController::class, 'create'])->name('contacts.create');
Route::post('/contacts', [ContactController::class, 'store'])->name('contacts.store');

