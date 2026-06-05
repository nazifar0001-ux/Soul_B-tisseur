<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\AuditController;

Route::get('/', function () {
    return redirect()->route('documents.index');
});

Route::middleware([\App\Http\Middleware\TenantMiddleware::class])->group(function () {
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::get('/audit', [AuditController::class, 'index'])->name('audit.index');
});
