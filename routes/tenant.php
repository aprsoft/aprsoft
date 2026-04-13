<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Tenant\Admin\{
    AlertController,
    ContractController,
    CustomerController,
    DocumentController,
    HomeController,
    MailController,
    MeterController,
    PaymentController,
    PdfController,
    ReadingController,
    ReportController,
    ServiceController,
    StretcheController,
    SupplierController,
    UserController
};

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {

    Route::get('/', function () {
        return redirect()->route('dashboard');
    });

    Route::prefix('admin')
        ->middleware('auth')
        ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */
        Route::get('dashboard', HomeController::class)->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | Users
        |--------------------------------------------------------------------------
        */
        Route::get('users', [UserController::class, 'index'])->name('users.index');
        Route::get('users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('users', [UserController::class, 'store'])->name('users.store');
        Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');
        Route::get('users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        /*
        |--------------------------------------------------------------------------
        | Customers
        |--------------------------------------------------------------------------
        */
        Route::get('customers/overdue', [CustomerController::class, 'overdue'])->name('customers.overdue');
        Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
        Route::get('customers/create', [CustomerController::class, 'create'])->name('customers.create');
        Route::post('customers', [CustomerController::class, 'store'])->name('customers.store');
        Route::get('customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
        Route::get('customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
        Route::put('customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
        Route::delete('customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');

        /*
        |--------------------------------------------------------------------------
        | Contracts
        |--------------------------------------------------------------------------
        */


        Route::get('contracts/active}', [ContractController::class, 'index'])->name('contracts.active.index');
        Route::get('contracts/terminated', [ContractController::class, 'index'])->name('contracts.terminated.index');
        Route::get('contracts/create', [ContractController::class, 'create'])->name('contracts.create');
        Route::post('contracts', [ContractController::class, 'store'])->name('contracts.store');
        Route::get('contracts/{contract}', [ContractController::class, 'show'])->name('contracts.show');
        Route::get('contracts/{contract}/edit', [ContractController::class, 'edit'])->name('contracts.edit');
        Route::put('contracts/{contract}', [ContractController::class, 'update'])->name('contracts.update');
        Route::delete('contracts/{contract}', [ContractController::class, 'destroy'])->name('contracts.destroy');

        

        /*
        |--------------------------------------------------------------------------
        | Stretches
        |--------------------------------------------------------------------------
        */
        Route::get('stretches', [StretcheController::class, 'index'])->name('stretches.index');
        Route::get('stretches/create', [StretcheController::class, 'create'])->name('stretches.create');
        Route::post('stretches', [StretcheController::class, 'store'])->name('stretches.store');
        Route::get('stretches/{stretche}', [StretcheController::class, 'show'])->name('stretches.show');
        Route::get('stretches/{stretche}/edit', [StretcheController::class, 'edit'])->name('stretches.edit');
        Route::put('stretches/{stretche}', [StretcheController::class, 'update'])->name('stretches.update');
        Route::delete('stretches/{stretche}', [StretcheController::class, 'destroy'])->name('stretches.destroy');

        /*
        |--------------------------------------------------------------------------
        | Documents
        |--------------------------------------------------------------------------
        */
        Route::get('documents/supplier/{supplier?}', [DocumentController::class, 'index'])->name('documents.supplier.index');
        Route::get('documents/meter/{meter?}', [DocumentController::class, 'index'])->name('documents.meter.index');
        Route::get('documents/customer/{customer?}', [DocumentController::class, 'index'])->name('documents.customer.index');
        Route::get('documents/contract/{contract}', [DocumentController::class, 'index'])->name('documents.contract.index');

        Route::get('documents/payment/supplier/{supplier?}', [DocumentController::class, 'index'])->name('documents.payment.supplier.index');
        Route::get('documents/payment/customer/{customer?}', [DocumentController::class, 'index'])->name('documents.payment.customer.index');
        Route::get('documents/payment/meter/{meter?}', [DocumentController::class, 'index'])->name('documents.payment.meter.index');
        Route::get('documents/payment/contract/{contract}', [DocumentController::class, 'index'])->name('documents.payment.contract.index');

        // Route::get('documents/payment/meter/{meter?}', [DocumentController::class, 'index'])->name('documents.payment.meter.index');

        

        // Route::get('documents/overdue/{customer?}', [DocumentController::class, 'overdue'])->name('documents.customer.overdue');
        Route::get('documents/overdue/{customer?}', [DocumentController::class, 'index'])->name('documents.customer.overdue');

        Route::get('documents', [DocumentController::class, 'index'])->name('documents.index');
        Route::get('documents/create', [DocumentController::class, 'create'])->name('documents.create');
        Route::post('documents', [DocumentController::class, 'store'])->name('documents.store');
        Route::get('documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
        Route::get('documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit');
        Route::put('documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
        Route::delete('documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

        /*
        |--------------------------------------------------------------------------
        | Meters
        |--------------------------------------------------------------------------
        */
        Route::get('meters', [MeterController::class, 'index'])->name('meters.index');
        Route::get('meters/create', [MeterController::class, 'create'])->name('meters.create');
        Route::post('meters', [MeterController::class, 'store'])->name('meters.store');
        Route::get('meters/{meter}', [MeterController::class, 'show'])->name('meters.show');
        Route::get('meters/{meter}/edit', [MeterController::class, 'edit'])->name('meters.edit');
        Route::put('meters/{meter}', [MeterController::class, 'update'])->name('meters.update');
        Route::delete('meters/{meter}', [MeterController::class, 'destroy'])->name('meters.destroy');

        /*
        |--------------------------------------------------------------------------
        | Readings
        |--------------------------------------------------------------------------
        */
        Route::get('readings', [ReadingController::class, 'index'])->name('readings.index');
        Route::get('readings/meter/{meter}', [ReadingController::class, 'index'])->name('readings.meter.index');
        Route::get('readings/create', [ReadingController::class, 'create'])->name('readings.create');
        Route::post('readings', [ReadingController::class, 'store'])->name('readings.store');
        Route::get('readings/{reading}', [ReadingController::class, 'show'])->name('readings.show');
        Route::get('readings/{reading}/edit', [ReadingController::class, 'edit'])->name('readings.edit');
        Route::put('readings/{reading}', [ReadingController::class, 'update'])->name('readings.update');
        Route::delete('readings/{reading}', [ReadingController::class, 'destroy'])->name('readings.destroy');

        /*
        |--------------------------------------------------------------------------
        | Suppliers
        |--------------------------------------------------------------------------
        */
        Route::get('suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
        Route::get('suppliers/create', [SupplierController::class, 'create'])->name('suppliers.create');
        Route::post('suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
        Route::get('suppliers/{supplier}', [SupplierController::class, 'show'])->name('suppliers.show');
        Route::get('suppliers/{supplier}/edit', [SupplierController::class, 'edit'])->name('suppliers.edit');
        Route::put('suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
        Route::delete('suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');

        /*
        |--------------------------------------------------------------------------
        | Services
        |--------------------------------------------------------------------------
        */
        Route::get('services', [ServiceController::class, 'index'])->name('services.index');
        Route::get('services/create', [ServiceController::class, 'create'])->name('services.create');
        Route::post('services', [ServiceController::class, 'store'])->name('services.store');
        Route::get('services/{service}', [ServiceController::class, 'show'])->name('services.show');
        // Route::get('services/{service}/edit', [ServiceController::class, 'edit'])->name('services.edit');
        // Route::put('services/{service}', [ServiceController::class, 'update'])->name('services.update');
        Route::delete('services/{service}', [ServiceController::class, 'destroy'])->name('services.destroy');

        /*
        |--------------------------------------------------------------------------
        | Payments
        |--------------------------------------------------------------------------
        */
        Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::get('payments/index-create', [PaymentController::class, 'indexCreate'])->name('payments.index.create');
        Route::get('payments/create/customer/{customer}', [PaymentController::class, 'create'])->name('payments.create.customer');
        Route::get('payments/create/meter/{meter}', [PaymentController::class, 'create'])->name('payments.create.meter');
        Route::post('payments', [PaymentController::class, 'store'])->name('payments.store');
        Route::get('payments/{payment}', [PaymentController::class, 'show'])->name('payments.show');
        Route::get('payments/{payment}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
        Route::put('payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');
        Route::delete('payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');

        /*
        |--------------------------------------------------------------------------
        | Reports
        |--------------------------------------------------------------------------
        */
        Route::get('reports/cash', [ReportController::class, 'cash'])->name('reports.cash');
        Route::get('reports/amount-mts3-per-year', [ReportController::class, 'amountMts3PerYear'])->name('reports.amountMts3PerYear');

        /*
        |--------------------------------------------------------------------------
        | Pdf / Mail / Alerts
        |--------------------------------------------------------------------------
        */
        Route::post('pdf/generate', [PdfController::class, 'generate'])->name('pdf.generate');
        Route::post('mail/send', [MailController::class, 'send'])->name('mail.send');
        Route::get('alerts', [AlertController::class, 'index'])->name('alerts.index');
    });

    require __DIR__ . '/auth.php';
});

Route::middleware('auth')->group(function () {
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
