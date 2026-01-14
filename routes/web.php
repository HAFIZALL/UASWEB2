<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\FakultasController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;

// ==========================================
// WELCOME PAGE
// ==========================================
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('welcome');
})->name('welcome');

// ==========================================
// AUTHENTICATION ROUTES (Laravel Breeze)
// ==========================================
require __DIR__.'/auth.php';

// ==========================================
// PROTECTED ROUTES (Dengan Auth & Verified)
// ==========================================
Route::middleware(['auth', 'verified'])->group(function () {
    
    // ==========================================
    // DASHBOARD ROUTES
    // ==========================================
    
    // Main Dashboard - Auto redirect berdasarkan role
    Route::get('/dashboard', function () {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('dashboard.admin');
        } else {
            return redirect()->route('dashboard.mahasiswa');
        }
    })->name('dashboard');
    
    // Dashboard Admin
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
        ->name('dashboard.admin');
    
    // Dashboard Mahasiswa
    Route::get('/dashboard/mahasiswa', [DashboardController::class, 'mahasiswa'])
        ->name('dashboard.mahasiswa');
    
    // AJAX Get Dashboard Data
    Route::get('/dashboard/getData', [DashboardController::class, 'getDashboardData'])
        ->name('dashboard.getData');
    
    // AJAX Check New Mahasiswa
    Route::get('/dashboard/checkNew', [DashboardController::class, 'checkNewMahasiswa'])
        ->name('dashboard.checkNew');
    
    // ==========================================
    // MAHASISWA ROUTES
    // ==========================================
    
    // AJAX DataTables Routes
    Route::get('/mahasiswa-data', [MahasiswaController::class, 'getData'])
        ->name('mahasiswa.data');
    Route::get('/mahasiswa/getData', [MahasiswaController::class, 'getData'])
        ->name('mahasiswa.getData');
    
    // Export Routes
    Route::get('/mahasiswa/export/excel', [MahasiswaController::class, 'export'])
        ->name('mahasiswa.export.excel');
    Route::get('/mahasiswa/export', [MahasiswaController::class, 'export'])
        ->name('mahasiswa.export');
    
    // PDF Routes
    Route::get('/mahasiswa/export/pdf-all', [MahasiswaController::class, 'generatePdfAll'])
        ->name('mahasiswa.export.pdf.all');
    Route::get('/mahasiswa/pdf/all', [MahasiswaController::class, 'generatePdfAll'])
        ->name('mahasiswa.pdf.all');
    Route::get('/mahasiswa/{id}/pdf', [MahasiswaController::class, 'generatePdf'])
        ->name('mahasiswa.pdf')
        ->where('id', '[0-9]+');
    Route::get('/mahasiswa/pdf/{id}', [MahasiswaController::class, 'generatePdf'])
        ->name('mahasiswa.pdf.single')
        ->where('id', '[0-9]+');
    
    // Import Routes
    Route::post('/mahasiswa/import/excel', [MahasiswaController::class, 'import'])
        ->name('mahasiswa.import.excel');
    Route::post('/mahasiswa/import', [MahasiswaController::class, 'import'])
        ->name('mahasiswa.import');
    
    // Template Routes
    Route::get('/mahasiswa/template/download', [MahasiswaController::class, 'downloadTemplate'])
        ->name('mahasiswa.template.download');
    Route::get('/mahasiswa/template', [MahasiswaController::class, 'downloadTemplate'])
        ->name('mahasiswa.template');
    
    // Resource Routes (CRUD) - HARUS DI PALING BAWAH
    Route::resource('mahasiswa', MahasiswaController::class);
    
    // ==========================================
    // FAKULTAS ROUTES
    // ==========================================
    
    // AJAX DataTables Routes (WAJIB ADA - Digunakan di view!)
    Route::get('/fakultas-data', [FakultasController::class, 'getData'])
        ->name('fakultas.data');
    Route::get('/fakultas/getData', [FakultasController::class, 'getData'])
        ->name('fakultas.getData');
    
    // Resource Routes (CRUD)
    // Menghasilkan routes:
    // GET    /fakultas              → fakultas.index
    // GET    /fakultas/create       → fakultas.create
    // POST   /fakultas              → fakultas.store      ✅ SIMPAN
    // GET    /fakultas/{id}         → fakultas.show
    // GET    /fakultas/{id}/edit    → fakultas.edit
    // PUT    /fakultas/{id}         → fakultas.update    ✅ UPDATE
    // PATCH  /fakultas/{id}         → fakultas.update    ✅ UPDATE (alias)
    // DELETE /fakultas/{id}         → fakultas.destroy   ✅ HAPUS
    Route::resource('fakultas', FakultasController::class);
    
    // ==========================================
    // PRODI ROUTES
    // ==========================================
    
    // AJAX DataTables Routes (WAJIB ADA - Digunakan di view!)
    Route::get('/prodi-data', [ProdiController::class, 'getData'])
        ->name('prodi.data');
    Route::get('/prodi/getData', [ProdiController::class, 'getData'])
        ->name('prodi.getData');
    
    // Resource Routes (CRUD)
    // Menghasilkan routes:
    // GET    /prodi                 → prodi.index
    // GET    /prodi/create          → prodi.create
    // POST   /prodi                 → prodi.store         ✅ SIMPAN
    // GET    /prodi/{id}            → prodi.show
    // GET    /prodi/{id}/edit       → prodi.edit
    // PUT    /prodi/{id}            → prodi.update        ✅ UPDATE
    // PATCH  /prodi/{id}            → prodi.update        ✅ UPDATE (alias)
    // DELETE /prodi/{id}            → prodi.destroy       ✅ HAPUS
    Route::resource('prodi', ProdiController::class);
    
    // ==========================================
    // PROFILE ROUTES (Laravel Breeze)
    // ==========================================
    
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// ==========================================
// CATATAN PENTING UNTUK DEBUGGING
// ==========================================
/*
❗ JIKA SIMPAN/EDIT TIDAK BERFUNGSI, CEK INI:

1. CSRF Token Issue
   - Pastikan ada <meta name="csrf-token"> di layout
   - Pastikan $.ajaxSetup sudah set CSRF token

2. Method Spoofing untuk PUT/DELETE
   - Laravel hanya terima POST dari form HTML
   - Untuk PUT/DELETE via AJAX, harus ditambahkan _method

3. Routes yang digunakan di view:
   
   FAKULTAS:
   - POST   /fakultas           → untuk SIMPAN (fakultas.store)
   - PUT    /fakultas/{id}      → untuk UPDATE (fakultas.update)
   - DELETE /fakultas/{id}      → untuk HAPUS (fakultas.destroy)
   - GET    /fakultas/{id}/edit → untuk ambil data edit
   - GET    /fakultas/{id}      → untuk detail
   - GET    /fakultas-data      → untuk DataTables (fakultas.data)
   
   PRODI:
   - POST   /prodi              → untuk SIMPAN (prodi.store)
   - PUT    /prodi/{id}         → untuk UPDATE (prodi.update)
   - DELETE /prodi/{id}         → untuk HAPUS (prodi.destroy)
   - GET    /prodi/{id}/edit    → untuk ambil data edit
   - GET    /prodi/{id}         → untuk detail
   - GET    /prodi-data         → untuk DataTables (prodi.data)

4. Response yang diharapkan dari Controller:
   - Success: { success: true, message: "...", data: {...} }
   - Error: { success: false, errors: {...} } dengan status 422

5. Validation Error Format (status 422):
   {
     "success": false,
     "errors": {
       "nama_fakultas": ["Nama fakultas wajib diisi"],
       "kode_fakultas": ["Kode fakultas sudah terdaftar"]
     }
   }
*/