<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\banned;
use App\Http\Controllers\ColocationController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\QuiDoitAQuiController;

Route::get('/', function () {
    return view('auth.login');
})->name('out');
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', banned::class])->name('dashboard');

Route::middleware(['auth', banned::class])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/admin/statistic', [AdminController::class, 'statistic'])->name('admin.statistic');
    Route::get('/admin/ban-user/{id}', [AdminController::class, 'banUser'])->name('admin.ban-user');

    Route::get('colocation', [ColocationController::class, 'index'])->name('colocations.index');
    Route::post('/colocations', [ColocationController::class, 'store'])->name('colocations.store');
    Route::post('/colocations/leave/{colocation}', [ColocationController::class, 'leave'])->name('colocations.leave');
    Route::post('/colocations/{colocation}', [ColocationController::class, 'cancel'])->name('colocations.cancel');
    Route::get('/colocations/show/{colocation}', [ColocationController::class, 'show'])->name('colocations.show');
    Route::get('/colocations/remove-member/{colocation}/{member}', [ColocationController::class, 'removeMember'])->name('colocations.remove-member');

    Route::post('/colocations/invite/{colocation}', [InvitationController::class, 'invite'])->name('colocations.invite');
    Route::get('/invitations/accept/{token}', [InvitationController::class, 'acceptInvitation'])->name('colocations.invitations.accept');

    Route::post('/colocations/category/{colocation}', [CategoryController::class, 'addCategory'])->name('colocations.category');
    Route::post('/colocations/expenses/{colocation}', [ExpenseController::class, 'addExpense'])->name('colocations.expense.store');

    Route::post('/colocations/qui-doit-a-qui/{colocation}/{doitPayeId}/{aUserId}', [QuiDoitAQuiController::class, 'paye'])->name('colocations.payer');
});

require __DIR__ . '/auth.php';
