<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDoctorController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\Admin\AdminAppointmentController;
use App\Http\Controllers\Admin\AdminPatientController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminTreatmentController;
use App\Http\Controllers\Admin\AdminPrescriptionController;
use App\Http\Controllers\Admin\AdminInvoiceController;
use App\Http\Controllers\Admin\AdminToothChartController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('doctors', AdminDoctorController::class);
    Route::resource('services', AdminServiceController::class);
    Route::resource('patients', AdminPatientController::class);

    Route::get('/appointments/daily-register', [AdminAppointmentController::class, 'dailyRegister'])->name('appointments.daily-register');
    Route::get('/follow-ups', [AdminAppointmentController::class, 'followUps'])->name('follow-ups.index');

    Route::get('/appointments', [AdminAppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/create', [AdminAppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AdminAppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/{appointment}', [AdminAppointmentController::class, 'show'])->name('appointments.show');
    Route::get('/appointments/{appointment}/edit', [AdminAppointmentController::class, 'edit'])->name('appointments.edit');
    Route::put('/appointments/{appointment}', [AdminAppointmentController::class, 'update'])->name('appointments.update');
    Route::patch('/appointments/{appointment}/status', [AdminAppointmentController::class, 'updateStatus'])->name('appointments.update-status');
    Route::patch('/appointments/{appointment}/consultation', [AdminAppointmentController::class, 'updateConsultation'])->name('appointments.update-consultation');
    Route::patch('/appointments/{appointment}/follow-up-called', [AdminAppointmentController::class, 'markFollowUpCalled'])->name('appointments.follow-up-called');
    Route::patch('/appointments/{appointment}/follow-up-reschedule', [AdminAppointmentController::class, 'rescheduleFollowUp'])->name('appointments.follow-up-reschedule');
    Route::delete('/appointments/{appointment}', [AdminAppointmentController::class, 'destroy'])->name('appointments.destroy');

    Route::resource('treatments', AdminTreatmentController::class);
    Route::resource('prescriptions', AdminPrescriptionController::class);
    Route::get('/prescriptions/{prescription}/print', [AdminPrescriptionController::class, 'print'])->name('prescriptions.print');

    Route::get('/invoices', [AdminInvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/create', [AdminInvoiceController::class, 'create'])->name('invoices.create');
    Route::post('/invoices', [AdminInvoiceController::class, 'store'])->name('invoices.store');
    Route::get('/invoices/{invoice}', [AdminInvoiceController::class, 'show'])->name('invoices.show');
    Route::get('/invoices/{invoice}/print', [AdminInvoiceController::class, 'print'])->name('invoices.print');
    Route::get('/invoices/{invoice}/edit', [AdminInvoiceController::class, 'edit'])->name('invoices.edit');
    Route::put('/invoices/{invoice}', [AdminInvoiceController::class, 'update'])->name('invoices.update');
    Route::post('/invoices/{invoice}/payment', [AdminInvoiceController::class, 'recordPayment'])->name('invoices.payment');
    Route::delete('/invoices/{invoice}', [AdminInvoiceController::class, 'destroy'])->name('invoices.destroy');

    Route::get('/tooth-chart', [AdminToothChartController::class, 'index'])->name('tooth-chart.index');
    Route::post('/tooth-chart', [AdminToothChartController::class, 'update'])->name('tooth-chart.update');
    Route::delete('/tooth-chart', [AdminToothChartController::class, 'destroy'])->name('tooth-chart.destroy');

    Route::get('/contact', [AdminContactController::class, 'index'])->name('contact.index');
    Route::put('/contact', [AdminContactController::class, 'update'])->name('contact.update');
    Route::get('/contact/messages/{message}', [AdminContactController::class, 'showMessage'])->name('contact.messages.show');
    Route::patch('/contact/messages/{message}/replied', [AdminContactController::class, 'markReplied'])->name('contact.messages.replied');
    Route::delete('/contact/messages/{message}', [AdminContactController::class, 'destroyMessage'])->name('contact.messages.destroy');
});
