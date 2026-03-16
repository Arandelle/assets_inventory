<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PrintFunctionController;
use App\Http\Controllers\CategoryItemController;

use Illuminate\Support\Facades\Route;


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

Route::get('/employees/{employee}/print', [ PrintFunctionController::class, 'print' ])->name('employees.print');

Route::get('inventories/inventory/print', [ PrintFunctionController::class, 'inventory_overall_print' ])->name('inventory.print');





require __DIR__.'/auth.php';
