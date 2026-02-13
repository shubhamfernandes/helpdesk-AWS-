<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\TicketFileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = request()->user();

    if ($user?->is_admin) {
        return redirect()->route('admin.tickets.index');
    }

    return redirect()->route('tickets.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
      Route::resource('tickets', TicketController::class)->only([
  'index', 'create', 'store', 'show', 'edit', 'update',
]);

Route::get('/ticket-files/{file}/download', [TicketFileController::class, 'download'])
        ->name('ticket-files.download');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/tickets', [AdminTicketController::class, 'index'])
            ->name('tickets.index');
        Route::patch('/tickets/{ticket}/workflow', [AdminTicketController::class, 'updateWorkflow'])
            ->name('tickets.workflow.update');

    });

require __DIR__.'/auth.php';
