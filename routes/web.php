<?php

use App\Http\Controllers\Membre;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/membre',[Membre::class,'index'])->name('membre.index');
Route::get('/membre/create',[Membre::class, 'create'])->name('membre.create');
Route::post('/membre/save',[Membre::class,'store'])->name('membre.save');
Route::get('/membre/edit/{id}',[Membre::class,'edit'])->name('membre.edit');
Route::put('/membre/update/{id}',[Membre::class,'update'])->name('membre.update');
Route::delete('/membre/delete/{id}',[Membre::class,'destroy'])->name('membre.delete');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
