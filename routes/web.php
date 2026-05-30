<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\BedController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('home'); 
})->name('home');

Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
Route::get('/patients/create', [PatientController::class, 'create'])->name('patients.create');
Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');
Route::get('/patients/{id}', [PatientController::class, 'show'])->name('patients.show');
Route::get('/patients/{id}/edit', [PatientController::class, 'edit'])->name('patients.edit');
Route::put('/patients/{id}', [PatientController::class, 'update'])->name('patients.update');
Route::delete('/patients/{id}', [PatientController::class, 'destroy'])->name('patients.destroy');

Route::resource('doctors', DoctorController::class);

Route::resource('medicines', MedicineController::class);

Route::resource('beds', BedController::class);

Route::get('/admin/login', [AdminController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'authenticate'])->name('admin.authenticate');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');



// Admin Dashboard (Protected)
// Route::middleware('auth')->group(function () {
//     Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
// });
// routes/web.php
use App\Http\Controllers\BillController;

Route::get('patients/{patient}/bill/create', [BillController::class, 'create'])->name('patients.bill.create');
Route::post('patients/{patient}/bill', [BillController::class, 'store'])->name('patients.bill.store');
Route::get('bills/{bill}', [BillController::class, 'show'])->name('bills.show');
Route::get('bills/{bill}/download', [BillController::class, 'download'])->name('bills.download');
