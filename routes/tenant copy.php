<?php

declare(strict_types=1);

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Tenant\Admin\AlertController;
use App\Http\Controllers\Tenant\Admin\CustomerController;
use App\Http\Controllers\Tenant\Admin\ContractController;
use App\Http\Controllers\Tenant\Admin\HomeController;
use App\Http\Controllers\Tenant\Admin\DocumentController;
use App\Http\Controllers\Tenant\Admin\MailController;
use App\Http\Controllers\Tenant\Admin\MeterController;
use App\Http\Controllers\Tenant\Admin\PaymentController;
use App\Http\Controllers\Tenant\Admin\UserController;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;
use App\Http\Controllers\Tenant\Admin\PdfController;
use App\Http\Controllers\Tenant\Admin\ReadingController;
use App\Http\Controllers\Tenant\Admin\ServiceController;
use App\Http\Controllers\Tenant\Admin\StretcheController;
use App\Http\Controllers\Tenant\Admin\SupplierController;

Route::middleware([
    'web',
    InitializeTenancyByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {

    route::get('/',function(){

        return redirect()->route('dashboard');
    });


    Route::prefix('/admin')->middleware(['auth'])
        ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Home
        |--------------------------------------------------------------------------
        */    

            Route::get('/dashboard',HomeController::class)->name('dashboard');   
                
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
        /*

        |--------------------------------------------------------------------------
        | Customers
        |--------------------------------------------------------------------------
        */
            Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
            Route::get('customers/create', [CustomerController::class, 'create'])->name('customers.create');
            Route::post('customers', [CustomerController::class, 'store'])->name('customers.store');
            Route::get('customers/overdue', [CustomerController::class, 'overdue'])->name('customers.overdue');
            Route::get('customers/{customer}', [CustomerController::class, 'show'])->name('customers.show'); 
            Route::get('customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
            Route::put('customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
            Route::delete('customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');

            
        /*

        |--------------------------------------------------------------------------
        | Contracts
        |--------------------------------------------------------------------------
        */
            Route::get('contracts', [ContractController::class, 'index'])->name('contracts.index');
            Route::get('contracts/active', [ContractController::class, 'index'])->name('contracts.active.index');
            Route::get('contracts/noactive', [ContractController::class, 'index'])->name('contracts.noactive.index');
            Route::get('contracts/create', [ContractController::class, 'create'])->name('contracts.create');
            Route::post('contracts', [ContractController::class, 'store'])->name('contracts.store');
            Route::get('contracts/{contract}', [ContractController::class, 'show'])->name('contracts.show'); 
            Route::get('contracts/{contract}/edit', [ContractController::class, 'edit'])->name('contracts.edit');
            Route::put('contracts/{contract}', [ContractController::class, 'update'])->name('contracts.update');
            Route::delete('contracts/{contract}', [ContractController::class, 'destroy'])->name('contracts.destroy');

        /*

        |--------------------------------------------------------------------------
        | Stretche
        |--------------------------------------------------------------------------
        */
            Route::get('stretches', [StretcheController::class, 'index'])->name('stretches.index');
            Route::get('stretches/create', [StretcheController::class, 'create'])->name('stretches.create');
            Route::post('stretches', [StretcheController::class, 'store'])->name('stretches.store');
            Route::get('stretches/{stretche}', [StretcheController::class, 'show'])->name('stretches.show'); 
            Route::get('stretches/{stretche}/edit', [StretcheController::class, 'edit'])->name('stretches.edit');
            Route::put('stretches/{stretche}', [StretcheController::class, 'update'])->name('stretches.update');
            Route::delete('stretches/{stretche}', [StretcheController::class, 'destroy'])->name('stretches.destroy');
    
        /*--------------------------------------------------------------------------
        | Documents
        |---------------------------------------------------------------------------
        */
            Route::get('documents', [DocumentController::class, 'index'])->name('documents.index');
            Route::get('documents/supplier/{supplier?}', [DocumentController::class, 'index'])->name('documents.supplier.index');
            Route::get('documents/customer/{customer?}', [DocumentController::class, 'index'])->name('documents.customer.index');
            Route::get('documents/overdue/{customer?}', [DocumentController::class, 'overdue'])->name('documents.customer.overdue');


            Route::get('documents/create', [DocumentController::class, 'create'])->name('documents.create');
            Route::post('documents', [DocumentController::class, 'store'])->name('documents.store');
            Route::get('documents/{document}', [DocumentController::class, 'show'])->name('documents.show'); 
            Route::get('documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit');
            Route::put('documents/{Document}', [DocumentController::class, 'update'])->name('documents.update');
            Route::delete('documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');
        
        /*--------------------------------------------------------------------------
        | Meters
        |---------------------------------------------------------------------------
        */
            Route::get('meters', [MeterController::class, 'index'])->name('meters.index');
            Route::get('meters/create', [MeterController::class, 'create'])->name('meters.create');
            Route::post('meters', [MeterController::class, 'store'])->name('meters.store');
            Route::get('meters/{meter}', [MeterController::class, 'show'])->name('meters.show'); 
            Route::get('meters/{meter}/edit', [MeterController::class, 'edit'])->name('meters.edit');
            Route::put('meters/{meter}', [MeterController::class, 'update'])->name('meters.update');
            Route::delete('meters/{meter}', [MeterController::class, 'destroy'])->name('meters.destroy');

        /*--------------------------------------------------------------------------
        | Readings
        |---------------------------------------------------------------------------
        */
            Route::get('readings', [ReadingController::class, 'index'])->name('readings.index');
            Route::get('readings/create', [ReadingController::class, 'create'])->name('readings.create');
            Route::post('readings', [ReadingController::class, 'store'])->name('readings.store');
            Route::get('readings/{reading}', [ReadingController::class, 'show'])->name('readings.show'); 
            Route::get('readings/{reading}/edit', [ReadingController::class, 'edit'])->name('readings.edit');
            Route::put('readings/{reading}', [ReadingController::class, 'update'])->name('readings.update');
            Route::delete('readings/{reading}', [ReadingController::class, 'destroy'])->name('readings.destroy');
    
        /*--------------------------------------------------------------------------
        | Suppliers
        |---------------------------------------------------------------------------
        */
            Route::get('suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
            Route::get('suppliers/create', [SupplierController::class, 'create'])->name('suppliers.create');
            Route::post('suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
            Route::get('suppliers/{supplier}', [SupplierController::class, 'show'])->name('suppliers.show'); 
            Route::get('suppliers/{supplier}/edit', [SupplierController::class, 'edit'])->name('suppliers.edit');
            Route::put('suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
            Route::delete('suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');
    

        /*--------------------------------------------------------------------------
        | Services
        |---------------------------------------------------------------------------
        */
            Route::get('services', [ServiceController::class, 'index'])->name('services.index');
            Route::get('services/create', [ServiceController::class, 'create'])->name('services.create');
            Route::post('services', [ServiceController::class, 'store'])->name('services.store');
            Route::get('services/{supplier}', [ServiceController::class, 'show'])->name('services.show'); 
            Route::get('services/{supplier}/edit', [ServiceController::class, 'edit'])->name('services.edit');
            Route::put('services/{supplier}', [ServiceController::class, 'update'])->name('services.update');
            Route::delete('services/{supplier}', [ServiceController::class, 'destroy'])->name('services.destroy');
    
        /*--------------------------------------------------------------------------
        | Payments
        |---------------------------------------------------------------------------
        */
            Route::get('payments', [PaymentController::class, 'index'])->name('payments.index');
            Route::get('payments/create', [PaymentController::class, 'create'])->name('payments.create');
            Route::post('payments', [PaymentController::class, 'store'])->name('payments.store');
            Route::get('payments/{payment}', [PaymentController::class, 'show'])->name('payments.show'); 
            Route::get('payments/{payment}/edit', [PaymentController::class, 'edit'])->name('payments.edit');
            Route::put('payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');
            Route::delete('payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
    
        /*
        |--------------------------------------------------------------------------
        | Pdf
        |--------------------------------------------------------------------------
        */            

         Route::post('/pdf/generate', [PdfController::class, 'generate'])->name('pdf.generate');
        
        /*
        |--------------------------------------------------------------------------
        | Mail
        |--------------------------------------------------------------------------
        */            

         Route::post('/mail/send', [MailController::class, 'send'])->name('mail.send');
        //  Route::post('/mail/send-and-print', [MailController::class, 'sendAndPrint'])->name('mail.send-and-print');

        Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');



    });       

    
    require __DIR__.'/auth.php';
});

    Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

