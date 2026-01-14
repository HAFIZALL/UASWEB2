<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\MahasiswaApiController;
use App\Http\Controllers\API\ProdiApiController;
use App\Http\Controllers\API\FakultasApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Base URL: http://localhost:8000/api
| 
| Semua endpoint API ada di file ini
|
*/

// ==========================================
// INFO & HEALTH CHECK
// ==========================================

Route::get('/', function () {
    return response()->json([
        'success' => true,
        'message' => 'API Sistem Mahasiswa v1.0',
        'endpoints' => [
            'mahasiswa' => url('/api/mahasiswa'),
            'prodi' => url('/api/prodi'),
            'fakultas' => url('/api/fakultas'),
            'statistics' => url('/api/mahasiswa/statistics'),
            'documentation' => url('/api/docs')
        ],
        'timestamp' => now()->toDateTimeString()
    ]);
});

Route::get('/docs', function () {
    return response()->json([
        'success' => true,
        'documentation' => [
            'base_url' => url('/api'),
            'version' => '1.0',
            'endpoints' => [
                'mahasiswa' => [
                    'GET /api/mahasiswa' => 'Get all mahasiswa (with pagination & filters)',
                    'GET /api/mahasiswa/{id}' => 'Get mahasiswa by ID',
                    'GET /api/mahasiswa/nim/{nim}' => 'Get mahasiswa by NIM',
                    'GET /api/mahasiswa/search?q={keyword}' => 'Search mahasiswa',
                    'GET /api/mahasiswa/statistics' => 'Get statistics',
                    'POST /api/mahasiswa' => 'Create new mahasiswa',
                    'PUT /api/mahasiswa/{id}' => 'Update mahasiswa',
                    'DELETE /api/mahasiswa/{id}' => 'Delete mahasiswa'
                ],
                'prodi' => [
                    'GET /api/prodi' => 'Get all prodi',
                    'GET /api/prodi/{id}' => 'Get prodi by ID',
                    'GET /api/prodi/kode/{kode}' => 'Get prodi by kode',
                    'GET /api/prodi/{id}/mahasiswa' => 'Get mahasiswa by prodi',
                    'POST /api/prodi' => 'Create new prodi',
                    'PUT /api/prodi/{id}' => 'Update prodi',
                    'DELETE /api/prodi/{id}' => 'Delete prodi'
                ],
                'fakultas' => [
                    'GET /api/fakultas' => 'Get all fakultas',
                    'GET /api/fakultas/{id}' => 'Get fakultas by ID',
                    'GET /api/fakultas/kode/{kode}' => 'Get fakultas by kode',
                    'GET /api/fakultas/{id}/prodi' => 'Get prodi by fakultas',
                    'GET /api/fakultas/{id}/mahasiswa' => 'Get mahasiswa by fakultas',
                    'GET /api/fakultas/{id}/statistics' => 'Get statistics by fakultas',
                    'POST /api/fakultas' => 'Create new fakultas',
                    'PUT /api/fakultas/{id}' => 'Update fakultas',
                    'DELETE /api/fakultas/{id}' => 'Delete fakultas'
                ]
            ]
        ]
    ]);
});

// ==========================================
// MAHASISWA API ROUTES
// ==========================================

// GET - Read Operations
Route::get('/mahasiswa', [MahasiswaApiController::class, 'index']);
Route::get('/mahasiswa/statistics', [MahasiswaApiController::class, 'statistics']);
Route::get('/mahasiswa/search', [MahasiswaApiController::class, 'search']);
Route::get('/mahasiswa/nim/{nim}', [MahasiswaApiController::class, 'showByNim']);
Route::get('/mahasiswa/{id}', [MahasiswaApiController::class, 'show']);

// POST - Create
Route::post('/mahasiswa', [MahasiswaApiController::class, 'store']);

// PUT - Update
Route::put('/mahasiswa/{id}', [MahasiswaApiController::class, 'update']);

// DELETE - Delete
Route::delete('/mahasiswa/{id}', [MahasiswaApiController::class, 'destroy']);

// ==========================================
// PRODI API ROUTES
// ==========================================

// GET - Read Operations
Route::get('/prodi', [ProdiApiController::class, 'index']);
Route::get('/prodi/kode/{kode}', [ProdiApiController::class, 'showByKode']);
Route::get('/prodi/{id}', [ProdiApiController::class, 'show']);
Route::get('/prodi/{id}/mahasiswa', [ProdiApiController::class, 'mahasiswa']);

// POST - Create
Route::post('/prodi', [ProdiApiController::class, 'store']);

// PUT - Update
Route::put('/prodi/{id}', [ProdiApiController::class, 'update']);

// DELETE - Delete
Route::delete('/prodi/{id}', [ProdiApiController::class, 'destroy']);

// ==========================================
// FAKULTAS API ROUTES
// ==========================================

// GET - Read Operations
Route::get('/fakultas', [FakultasApiController::class, 'index']);
Route::get('/fakultas/kode/{kode}', [FakultasApiController::class, 'showByKode']);
Route::get('/fakultas/{id}', [FakultasApiController::class, 'show']);
Route::get('/fakultas/{id}/prodi', [FakultasApiController::class, 'prodi']);
Route::get('/fakultas/{id}/mahasiswa', [FakultasApiController::class, 'mahasiswa']);
Route::get('/fakultas/{id}/statistics', [FakultasApiController::class, 'statistics']);

// POST - Create
Route::post('/fakultas', [FakultasApiController::class, 'store']);

// PUT - Update
Route::put('/fakultas/{id}', [FakultasApiController::class, 'update']);

// DELETE - Delete
Route::delete('/fakultas/{id}', [FakultasApiController::class, 'destroy']);

// ==========================================
// PROTECTED ROUTES (Optional - dengan Auth)
// ==========================================
/*
Uncomment jika ingin menggunakan authentication

Route::middleware('auth:sanctum')->group(function () {
    
    // Mahasiswa - Protected
    Route::post('/mahasiswa', [MahasiswaApiController::class, 'store']);
    Route::put('/mahasiswa/{id}', [MahasiswaApiController::class, 'update']);
    Route::delete('/mahasiswa/{id}', [MahasiswaApiController::class, 'destroy']);
    
    // Prodi - Protected
    Route::post('/prodi', [ProdiApiController::class, 'store']);
    Route::put('/prodi/{id}', [ProdiApiController::class, 'update']);
    Route::delete('/prodi/{id}', [ProdiApiController::class, 'destroy']);
    
    // Fakultas - Protected
    Route::post('/fakultas', [FakultasApiController::class, 'store']);
    Route::put('/fakultas/{id}', [FakultasApiController::class, 'update']);
    Route::delete('/fakultas/{id}', [FakultasApiController::class, 'destroy']);
    
});
*/

// ==========================================
// FALLBACK ROUTE
// ==========================================

Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'Endpoint tidak ditemukan',
        'documentation' => url('/api/docs')
    ], 404);
});

/*
|--------------------------------------------------------------------------
| DOKUMENTASI LENGKAP
|--------------------------------------------------------------------------
|
| MAHASISWA ENDPOINTS:
| 
| 1. GET /api/mahasiswa
|    - Get all mahasiswa dengan pagination
|    - Query params: per_page, prodi_id, status, angkatan, jenis_kelamin
|    - Example: /api/mahasiswa?prodi_id=1&status=aktif&per_page=20
|
| 2. GET /api/mahasiswa/{id}
|    - Get mahasiswa by ID
|    - Example: /api/mahasiswa/1
|
| 3. GET /api/mahasiswa/nim/{nim}
|    - Get mahasiswa by NIM
|    - Example: /api/mahasiswa/nim/2024001
|
| 4. GET /api/mahasiswa/search?q={keyword}
|    - Search mahasiswa by nama, nim, email, no_hp
|    - Example: /api/mahasiswa/search?q=Ahmad
|
| 5. GET /api/mahasiswa/statistics
|    - Get statistics (total, per status, per gender, per angkatan, per prodi)
|    - Query params: prodi_id, angkatan
|    - Example: /api/mahasiswa/statistics?prodi_id=1
|
| 6. POST /api/mahasiswa
|    - Create new mahasiswa
|    - Required fields: nim, nama, tempat_lahir, tanggal_lahir, jenis_kelamin, 
|                       email, no_hp, angkatan, alamat, prodi_id, status
|
| 7. PUT /api/mahasiswa/{id}
|    - Update mahasiswa
|    - Same fields as POST
|
| 8. DELETE /api/mahasiswa/{id}
|    - Delete mahasiswa
|
|--------------------------------------------------------------------------
|
| PRODI ENDPOINTS:
|
| 1. GET /api/prodi
|    - Get all prodi
|    - Query params: fakultas_id, jenjang
|    - Example: /api/prodi?fakultas_id=1&jenjang=S1
|
| 2. GET /api/prodi/{id}
|    - Get prodi by ID dengan detail fakultas
|    - Example: /api/prodi/1
|
| 3. GET /api/prodi/kode/{kode}
|    - Get prodi by kode
|    - Example: /api/prodi/kode/TI
|
| 4. GET /api/prodi/{id}/mahasiswa
|    - Get mahasiswa list by prodi
|    - Query params: per_page, status, angkatan
|    - Example: /api/prodi/1/mahasiswa?status=aktif
|
| 5. POST /api/prodi
|    - Create new prodi
|    - Required: fakultas_id, kode_prodi, nama_prodi, jenjang, kuota
|
| 6. PUT /api/prodi/{id}
|    - Update prodi
|
| 7. DELETE /api/prodi/{id}
|    - Delete prodi (if no mahasiswa)
|
|--------------------------------------------------------------------------
|
| FAKULTAS ENDPOINTS:
|
| 1. GET /api/fakultas
|    - Get all fakultas dengan count prodi & mahasiswa
|
| 2. GET /api/fakultas/{id}
|    - Get fakultas by ID dengan list prodi
|    - Example: /api/fakultas/1
|
| 3. GET /api/fakultas/kode/{kode}
|    - Get fakultas by kode
|    - Example: /api/fakultas/kode/FT
|
| 4. GET /api/fakultas/{id}/prodi
|    - Get prodi list by fakultas
|    - Example: /api/fakultas/1/prodi
|
| 5. GET /api/fakultas/{id}/mahasiswa
|    - Get mahasiswa list by fakultas
|    - Query params: per_page, prodi_id, status, angkatan
|    - Example: /api/fakultas/1/mahasiswa?status=aktif
|
| 6. GET /api/fakultas/{id}/statistics
|    - Get statistics by fakultas (per prodi, per status, per jenjang)
|    - Example: /api/fakultas/1/statistics
|
| 7. POST /api/fakultas
|    - Create new fakultas
|    - Required: kode_fakultas, nama_fakultas
|
| 8. PUT /api/fakultas/{id}
|    - Update fakultas
|
| 9. DELETE /api/fakultas/{id}
|    - Delete fakultas (if no prodi)
|
|--------------------------------------------------------------------------
|
| RESPONSE FORMAT:
|
| Success Response:
| {
|     "success": true,
|     "message": "Data berhasil diambil",
|     "data": { ... }
| }
|
| Error Response:
| {
|     "success": false,
|     "message": "Error message here",
|     "errors": { ... } // for validation errors
| }
|
| Pagination Response:
| {
|     "success": true,
|     "message": "Data berhasil diambil",
|     "data": {
|         "current_page": 1,
|         "data": [ ... ],
|         "first_page_url": "...",
|         "from": 1,
|         "last_page": 5,
|         "last_page_url": "...",
|         "next_page_url": "...",
|         "path": "...",
|         "per_page": 15,
|         "prev_page_url": null,
|         "to": 15,
|         "total": 100
|     }
| }
|
*/