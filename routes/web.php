<?php

use App\Http\Controllers\MenuItemController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('menu.index');
});

// Customer menu: only available items are shown.
Route::get('/menu', [MenuItemController::class, 'index'])->name('menu.index');

Route::get('/dev-admin-login', function () {
    session([
        'current_user' => [
            'id' => 1,
            'role' => 'admin',
        ],
    ]);

    return redirect('/admin/menu');
});
// Admin menu management. Protected by the temporary shared stub-login convention.
Route::prefix('admin')->name('admin.')->middleware('stub.admin')->group(function () {
    Route::get('/menu', [MenuItemController::class, 'adminIndex'])->name('menu.index');
    Route::get('/menu/create', [MenuItemController::class, 'create'])->name('menu.create');
    Route::post('/menu', [MenuItemController::class, 'store'])->name('menu.store');
    Route::get('/menu/{menuItem}/edit', [MenuItemController::class, 'edit'])->name('menu.edit');
    Route::put('/menu/{menuItem}', [MenuItemController::class, 'update'])->name('menu.update');
    Route::delete('/menu/{menuItem}', [MenuItemController::class, 'destroy'])->name('menu.destroy');
    Route::patch('/menu/{menuItem}/availability', [MenuItemController::class, 'toggleAvailability'])->name('menu.availability');
});
