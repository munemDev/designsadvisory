<?php

// Loaded from bootstrap/app.php with: prefix admin, name admin., middleware web + auth + can:access-admin.

use App\Http\Controllers\Admin;
use Illuminate\Support\Facades\Route;

Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

Route::middleware('can:manage-operations')->group(function () {
    Route::get('leads', [Admin\LeadController::class, 'index'])->name('leads.index');
    Route::get('leads/export', [Admin\LeadController::class, 'export'])->name('leads.export');
    Route::get('leads/{lead}', [Admin\LeadController::class, 'show'])->name('leads.show');
    Route::put('leads/{lead}', [Admin\LeadController::class, 'update'])->name('leads.update');

    Route::get('orders', [Admin\OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order:reference}', [Admin\OrderController::class, 'show'])->name('orders.show');
    Route::put('orders/{order:reference}', [Admin\OrderController::class, 'update'])->name('orders.update');
    Route::post('orders/{order:reference}/payments', [Admin\OrderController::class, 'recordPayment'])->name('orders.payments.store');
    Route::post('orders/{order:reference}/assets', [Admin\OrderController::class, 'uploadAsset'])->name('orders.assets.store');
    Route::delete('orders/{order:reference}/assets/{asset}', [Admin\OrderController::class, 'destroyAsset'])->name('orders.assets.destroy');

    Route::get('briefs', [Admin\BriefController::class, 'index'])->name('briefs.index');
    Route::get('briefs/{brief:uuid}', [Admin\BriefController::class, 'show'])->name('briefs.show');
    Route::put('briefs/{brief:uuid}', [Admin\BriefController::class, 'update'])->name('briefs.update');
    Route::get('briefs/{brief:uuid}/attachments/{attachment}', [Admin\BriefController::class, 'attachment'])->name('briefs.attachment');

    Route::get('designs', [Admin\DesignController::class, 'index'])->name('designs.index');

    Route::get('designer-applications', [Admin\DesignerApplicationController::class, 'index'])->name('designer-applications.index');
    Route::get('designer-applications/{application}', [Admin\DesignerApplicationController::class, 'show'])->name('designer-applications.show');
    Route::post('designer-applications/{application}/approve', [Admin\DesignerApplicationController::class, 'approve'])->name('designer-applications.approve');
    Route::post('designer-applications/{application}/reject', [Admin\DesignerApplicationController::class, 'reject'])->name('designer-applications.reject');
    Route::get('designer-applications/{application}/files/{index}', [Admin\DesignerApplicationController::class, 'file'])->whereNumber('index')->name('designer-applications.file');

    Route::get('designers', [Admin\DesignerController::class, 'index'])->name('designers.index');
    Route::put('designers/{designer}', [Admin\DesignerController::class, 'update'])->name('designers.update');

    Route::get('support', [Admin\SupportController::class, 'index'])->name('support.index');
    Route::get('support/{ticket}', [Admin\SupportController::class, 'show'])->name('support.show');
    Route::put('support/{ticket}', [Admin\SupportController::class, 'update'])->name('support.update');

    Route::get('consents', [Admin\ConsentController::class, 'index'])->name('consents.index');
    Route::get('consents/export', [Admin\ConsentController::class, 'export'])->name('consents.export');
});

Route::middleware('can:manage-settings')->group(function () {
    Route::get('settings', [Admin\SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('settings', [Admin\SettingsController::class, 'update'])->name('settings.update');
    Route::get('users', [Admin\UserController::class, 'index'])->name('users.index');
    Route::post('users', [Admin\UserController::class, 'store'])->name('users.store');
    Route::put('users/{user}', [Admin\UserController::class, 'update'])->name('users.update');
    Route::get('brief-steps', [Admin\BriefStepController::class, 'index'])->name('brief-steps.index');
    Route::get('brief-steps/{step}/edit', [Admin\BriefStepController::class, 'edit'])->name('brief-steps.edit');
    Route::put('brief-steps/{step}', [Admin\BriefStepController::class, 'update'])->name('brief-steps.update');
});

// Generic CRUD (permission is checked per resource definition).
Route::prefix('r/{resource}')->name('resources.')->group(function () {
    Route::get('/', [Admin\ResourceController::class, 'index'])->name('index');
    Route::get('create', [Admin\ResourceController::class, 'create'])->name('create');
    Route::post('/', [Admin\ResourceController::class, 'store'])->name('store');
    Route::get('{id}/edit', [Admin\ResourceController::class, 'edit'])->whereNumber('id')->name('edit');
    Route::put('{id}', [Admin\ResourceController::class, 'update'])->whereNumber('id')->name('update');
    Route::delete('{id}', [Admin\ResourceController::class, 'destroy'])->whereNumber('id')->name('destroy');
});
