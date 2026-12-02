<?php

use Illuminate\Support\Facades\Route;
use Modules\Tenant\Http\Controllers\TenantController;

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('tenant/{tenant}/payments', [TenantController::class, 'payments'])->name('tenant.payments');
    Route::get('tenant/{tenant}/payment-history', [TenantController::class, 'paymentHistory'])->name('tenant.payment-history');
    Route::get('tenant/{tenant}/payment-history/data', [TenantController::class, 'paymentHistoryData'])->name('tenant.payment-history.data');
    Route::resource('tenant', TenantController::class)->names('tenant');
});
