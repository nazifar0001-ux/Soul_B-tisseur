<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\AuditController;

Route::get('/', function () {
    return redirect()->route('documents.index');
});

Route::middleware([\App\Http\Middleware\TenantMiddleware::class])->group(function () {
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    Route::post('/folders', [\App\Http\Controllers\FolderController::class, 'store'])->name('folders.store');
    Route::delete('/folders/{folder}', [\App\Http\Controllers\FolderController::class, 'destroy'])->name('folders.destroy');

    Route::post('/documents/{document}/approve', [DocumentController::class, 'approve'])->name('documents.approve');
    Route::post('/documents/{document}/reject', [DocumentController::class, 'reject'])->name('documents.reject');
    Route::post('/documents/{document}/share', [\App\Http\Controllers\ShareController::class, 'store'])->name('share.store');

    Route::get('/audit', [AuditController::class, 'index'])->name('audit.index');
});

Route::get('/s/{token}', [\App\Http\Controllers\ShareController::class, 'show'])->name('share.show');
Route::get('/s/{token}/download', [\App\Http\Controllers\ShareController::class, 'download'])->name('share.download');

Route::middleware(['auth', 'role:Super-admin SaaS'])->prefix('admin')->group(function () {
    Route::get('/', [\App\Http\Controllers\AdminController::class, 'index'])->name('admin.index');
    Route::post('/tenants', [\App\Http\Controllers\AdminController::class, 'storeTenant'])->name('admin.tenants.store');
});
