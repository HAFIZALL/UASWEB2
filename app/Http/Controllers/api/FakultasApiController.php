<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Fakultas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FakultasApiController extends Controller
{
    /**
     * Display a listing of fakultas
     * GET /api/fakultas
     */
    public function index()
    {
        try {
            $fakultas = Fakultas::withCount(['prodi', 'mahasiswa'])
                ->orderBy('nama_fakultas')
                ->get();
            
            // Add computed fields
            $fakultas = $fakultas->map(function($item) {
                return [
                    'id' => $item->id,
                    'kode_fakultas' => $item->kode_fakultas,
                    'nama_fakultas' => $item->nama_fakultas,
                    'dekan' => $item->dekan,
                    'deskripsi' => $item->deskripsi,
                    'total_prodi' => $item->prodi_count,
                    'total_mahasiswa' => $item->mahasiswa_count,
                    'rata_rata_prodi' => $item->prodi_count > 0 ? round($item->mahasiswa_count / $item->prodi_count, 2) : 0,
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at
                ];
            });
            
            return response()->json([
                'success' => true,
                'message' => 'Data fakultas berhasil diambil',
                'total' => $fakultas->count(),
                'data' => $fakultas
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified fakultas by ID
     * GET /api/fakultas/{id}
     */
    public function show($id)
    {
        try {
            $fakultas = Fakultas::withCount(['prodi', 'mahasiswa'])
                ->with('prodi')
                ->find($id);
            
            if (!$fakultas) {
                return response()->json([
                    'success' => false,
                    'message' => 'Fakultas tidak ditemukan'
                ], 404);
            }
            
            $data = [
                'id' => $fakultas->id,
                'kode_fakultas' => $fakultas->kode_fakultas,
                'nama_fakultas' => $fakultas->nama_fakultas,
                'dekan' => $fakultas->dekan,
                'deskripsi' => $fakultas->deskripsi,
                'total_prodi' => $fakultas->prodi_count,
                'total_mahasiswa' => $fakultas->mahasiswa_count,
                'rata_rata_prodi' => $fakultas->prodi_count > 0 ? round($fakultas->mahasiswa_count / $fakultas->prodi_count, 2) : 0,
                'daftar_prodi' => $fakultas->prodi->map(function($prodi) {
                    return [
                        'id' => $prodi->id,
                        'kode_prodi' => $prodi->kode_prodi,
                        'nama_prodi' => $prodi->jenjang . ' ' . $prodi->nama_prodi,
                        'jenjang' => $prodi->jenjang,
                        'kaprodi' => $prodi->kaprodi
                    ];
                }),
                'created_at' => $fakultas->created_at,
                'updated_at' => $fakultas->updated_at
            ];
            
            return response()->json([
                'success' => true,
                'message' => 'Data fakultas berhasil diambil',
                'data' => $data
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified fakultas by kode
     * GET /api/fakultas/kode/{kode}
     */
    public function showByKode($kode)
    {
        try {
            $fakultas = Fakultas::withCount(['prodi', 'mahasiswa'])
                ->with('prodi')
                ->where('kode_fakultas', $kode)
                ->first();
            
            if (!$fakultas) {
                return response()->json([
                    'success' => false,
                    'message' => 'Fakultas dengan kode ' . $kode . ' tidak ditemukan'
                ], 404);
            }
            
            $data = [
                'id' => $fakultas->id,
                'kode_fakultas' => $fakultas->kode_fakultas,
                'nama_fakultas' => $fakultas->nama_fakultas,
                'dekan' => $fakultas->dekan,
                'deskripsi' => $fakultas->deskripsi,
                'total_prodi' => $fakultas->prodi_count,
                'total_mahasiswa' => $fakultas->mahasiswa_count,
                'daftar_prodi' => $fakultas->prodi
            ];
            
            return response()->json([
                'success' => true,
                'message' => 'Data fakultas berhasil diambil',
                'data' => $data
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get prodi list by fakultas
     * GET /api/fakultas/{id}/prodi
     */
    public function prodi($id)
    {
        try {
            $fakultas = Fakultas::find($id);
            
            if (!$fakultas) {
                return response()->json([
                    'success' => false,
                    'message' => 'Fakultas tidak ditemukan'
                ], 404);
            }
            
            $prodi = $fakultas->prodi()
                ->withCount('mahasiswa')
                ->orderBy('nama_prodi')
                ->get()
                ->map(function($item) {
                    return [
                        'id' => $item->id,
                        'kode_prodi' => $item->kode_prodi,
                        'nama_prodi' => $item->nama_prodi,
                        'nama_lengkap' => $item->jenjang . ' ' . $item->nama_prodi,
                        'jenjang' => $item->jenjang,
                        'kaprodi' => $item->kaprodi,
                        'kuota' => $item->kuota,
                        'total_mahasiswa' => $item->mahasiswa_count,
                        'sisa_kuota' => $item->kuota - $item->mahasiswa_count
                    ];
                });
            
            return response()->json([
                'success' => true,
                'message' => 'Data prodi fakultas berhasil diambil',
                'fakultas' => [
                    'id' => $fakultas->id,
                    'nama_fakultas' => $fakultas->nama_fakultas
                ],
                'total' => $prodi->count(),
                'data' => $prodi
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get mahasiswa list by fakultas
     * GET /api/fakultas/{id}/mahasiswa
     */
    public function mahasiswa($id, Request $request)
    {
        try {
            $fakultas = Fakultas::find($id);
            
            if (!$fakultas) {
                return response()->json([
                    'success' => false,
                    'message' => 'Fakultas tidak ditemukan'
                ], 404);
            }
            
            $perPage = $request->get('per_page', 15);
            $prodi_id = $request->get('prodi_id');
            $status = $request->get('status');
            $angkatan = $request->get('angkatan');
            
            $query = $fakultas->mahasiswa()->with('prodi');
            
            if ($prodi_id) {
                $query->where('prodi_id', $prodi_id);
            }
            
            if ($status) {
                $query->where('status', $status);
            }
            
            if ($angkatan) {
                $query->where('angkatan', $angkatan);
            }
            
            $mahasiswa = $query->orderBy('nim')->paginate($perPage);
            
            return response()->json([
                'success' => true,
                'message' => 'Data mahasiswa fakultas berhasil diambil',
                'fakultas' => [
                    'id' => $fakultas->id,
                    'nama_fakultas' => $fakultas->nama_fakultas
                ],
                'data' => $mahasiswa
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get statistics by fakultas
     * GET /api/fakultas/{id}/statistics
     */
    public function statistics($id)
    {
        try {
            $fakultas = Fakultas::withCount(['prodi', 'mahasiswa'])->find($id);
            
            if (!$fakultas) {
                return response()->json([
                    'success' => false,
                    'message' => 'Fakultas tidak ditemukan'
                ], 404);
            }
            
            // Mahasiswa per prodi
            $perProdi = $fakultas->prodi()
                ->withCount('mahasiswa')
                ->get()
                ->map(function($prodi) {
                    return [
                        'prodi_id' => $prodi->id,
                        'nama_prodi' => $prodi->jenjang . ' ' . $prodi->nama_prodi,
                        'jenjang' => $prodi->jenjang,
                        'total_mahasiswa' => $prodi->mahasiswa_count,
                        'kuota' => $prodi->kuota,
                        'sisa_kuota' => $prodi->kuota - $prodi->mahasiswa_count
                    ];
                });
            
            // Mahasiswa per status
            $perStatus = $fakultas->mahasiswa()
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->get();
            
            // Mahasiswa per jenjang
            $perJenjang = $fakultas->prodi()
                ->withCount('mahasiswa')
                ->get()
                ->groupBy('jenjang')
                ->map(function($items, $jenjang) {
                    return [
                        'jenjang' => $jenjang,
                        'total_mahasiswa' => $items->sum('mahasiswa_count'),
                        'total_prodi' => $items->count()
                    ];
                })
                ->values();
            
            return response()->json([
                'success' => true,
                'message' => 'Statistik fakultas berhasil diambil',
                'data' => [
                    'fakultas' => [
                        'id' => $fakultas->id,
                        'nama_fakultas' => $fakultas->nama_fakultas,
                        'dekan' => $fakultas->dekan
                    ],
                    'total_prodi' => $fakultas->prodi_count,
                    'total_mahasiswa' => $fakultas->mahasiswa_count,
                    'rata_rata_mahasiswa_per_prodi' => $fakultas->prodi_count > 0 ? round($fakultas->mahasiswa_count / $fakultas->prodi_count, 2) : 0,
                    'per_prodi' => $perProdi,
                    'per_status' => $perStatus,
                    'per_jenjang' => $perJenjang
                ]
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created fakultas
     * POST /api/fakultas
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'kode_fakultas' => 'required|unique:fakultas,kode_fakultas|max:10',
                'nama_fakultas' => 'required|max:100',
                'deskripsi' => 'nullable',
                'dekan' => 'nullable|max:100'
            ], [
                'kode_fakultas.required' => 'Kode fakultas wajib diisi',
                'kode_fakultas.unique' => 'Kode fakultas sudah terdaftar',
                'nama_fakultas.required' => 'Nama fakultas wajib diisi'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $fakultas = Fakultas::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Fakultas berhasil ditambahkan',
                'data' => $fakultas
            ], 201);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified fakultas
     * PUT /api/fakultas/{id}
     */
    public function update(Request $request, $id)
    {
        try {
            $fakultas = Fakultas::find($id);

            if (!$fakultas) {
                return response()->json([
                    'success' => false,
                    'message' => 'Fakultas tidak ditemukan'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'kode_fakultas' => 'required|max:10|unique:fakultas,kode_fakultas,' . $id,
                'nama_fakultas' => 'required|max:100',
                'dekan' => 'nullable|max:100'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $fakultas->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Fakultas berhasil diupdate',
                'data' => $fakultas
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified fakultas
     * DELETE /api/fakultas/{id}
     */
    public function destroy($id)
    {
        try {
            $fakultas = Fakultas::find($id);

            if (!$fakultas) {
                return response()->json([
                    'success' => false,
                    'message' => 'Fakultas tidak ditemukan'
                ], 404);
            }

            // Check if fakultas has prodi
            if ($fakultas->prodi()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Fakultas tidak dapat dihapus karena masih memiliki program studi'
                ], 422);
            }

            $fakultas->delete();

            return response()->json([
                'success' => true,
                'message' => 'Fakultas berhasil dihapus'
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}