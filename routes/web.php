<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\BankSettingController;
use App\Http\Controllers\MessageTemplateController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\Admin\SystemSettingController;
use App\Http\Controllers\Admin\AdminBusinessController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;

/*
|--------------------------------------------------------------------------
| Public
|--------------------------------------------------------------------------
*/

Route::view('/', 'pages.landing')->name('landing');


/*
|--------------------------------------------------------------------------
| User Area (Tenant)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])
    ->prefix('app')
    ->name('app.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Customers
        Route::resource('customers', CustomerController::class)
            ->except(['create', 'show']);

        // Invoices
        Route::resource('invoices', InvoiceController::class)
            ->only(['index', 'create', 'store', 'show']);

        // Send Invoice (draft → unpaid)
        Route::patch('invoices/{invoice}/send', [InvoiceController::class, 'send'])
            ->name('invoices.send');

        // WhatsApp Manual
        Route::get('invoices/{invoice}/whatsapp', [InvoiceController::class, 'whatsapp'])
            ->name('invoices.whatsapp');

            Route::patch('invoices/{invoice}/paid', [InvoiceController::class, 'markAsPaid'])
    ->name('invoices.paid');

    Route::post('invoices/{invoice}/mark-paid',
    [InvoiceController::class, 'markPaid'])
    ->name('invoices.markPaid');



        // Settings
        Route::prefix('settings')
            ->name('settings.')
            ->group(function () {

                Route::get('bank', [BankSettingController::class, 'edit'])
                    ->name('bank.edit');

                Route::put('bank', [BankSettingController::class, 'update'])
                    ->name('bank.update');

                Route::get('template', [MessageTemplateController::class, 'edit'])
                    ->name('template.edit');

                Route::put('template', [MessageTemplateController::class, 'update'])
                    ->name('template.update');
            });
    });


/*
|--------------------------------------------------------------------------
| Admin Area
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('/dashboard/stats', [AdminDashboardController::class, 'stats'])
            ->name('dashboard.stats');

            Route::get('/settings/whatsapp', [SystemSettingController::class,'edit'])
    ->name('settings.whatsapp');

Route::put('/settings/whatsapp', [SystemSettingController::class,'update'])
    ->name('settings.whatsapp.update');

    Route::get('/businesses', [AdminBusinessController::class, 'index'])
    ->name('businesses.index');

    Route::get('/users', [AdminUserController::class, 'index'])
    ->name('users.index');

    Route::resource('/customers', AdminCustomerController::class)
    ->except(['show']);

    

    });


/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile/username', [ProfileController::class, 'updateUsername'])
        ->name('profile.username.update');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});



Route::get('/wow-secret-991', function () {
    return view('components.landing.WAW');
});

require __DIR__.'/auth.php';
