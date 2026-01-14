<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Prodi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProdiApiController extends Controller
{
    /**
     * Display a listing of prodi
     * GET /api/prodi
     * 
     * Query Params:
     * - fakultas_id: filter by fakultas
     * - jenjang: filter by jenjang (D3, D4, S1, S2, S3)
     */
    public function index(Request $request)
    {
        try {
            $fakultas_id = $request->get('fakultas_id');
            $jenjang = $request->get('jenjang');
            
            $query = Prodi::with('fakultas')->withCount('mahasiswa');
            
            // Apply filters
            if ($fakultas_id) {
                $query->where('fakultas_id', $fakultas_id);
            }
            
            if ($jenjang) {
                $query->where('jenjang', $jenjang);
            }
            
            $prodi = $query->orderBy('nama_prodi')->get();
            
            // Add computed fields
            $prodi = $prodi->map(function($item) {
                return [
                    'id' => $item->id,
                    'kode_prodi' => $item->kode_prodi,
                    'nama_prodi' => $item->nama_prodi,
                    'nama_lengkap' => $item->jenjang . ' ' . $item->nama_prodi,
                    'jenjang' => $item->jenjang,
                    'kaprodi' => $item->kaprodi,
                    'kuota' => $item->kuota,
                    'total_mahasiswa' => $item->mahasiswa_count,
                    'sisa_kuota' => $item->kuota - $item->mahasiswa_count,
                    'persentase_terisi' => $item->kuota > 0 ? round(($item->mahasiswa_count / $item->kuota) * 100, 2) : 0,
                    'fakultas' => [
                        'id' => $item->fakultas->id,
                        'kode_fakultas' => $item->fakultas->kode_fakultas,
                        'nama_fakultas' => $item->fakultas->nama_fakultas
                    ],
                    'created_at' => $item->created_at,
                    'updated_at' => $item->updated_at
                ];
            });
            
            return response()->json([
                'success' => true,
                'message' => 'Data prodi berhasil diambil',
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
     * Display the specified prodi by ID
     * GET /api/prodi/{id}
     */
    public function show($id)
    {
        try {
            $prodi = Prodi::with('fakultas')->withCount('mahasiswa')->find($id);
            
            if (!$prodi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Prodi tidak ditemukan'
                ], 404);
            }
            
            $data = [
                'id' => $prodi->id,
                'kode_prodi' => $prodi->kode_prodi,
                'nama_prodi' => $prodi->nama_prodi,
                'nama_lengkap' => $prodi->jenjang . ' ' . $prodi->nama_prodi,
                'jenjang' => $prodi->jenjang,
                'kaprodi' => $prodi->kaprodi,
                'kuota' => $prodi->kuota,
                'total_mahasiswa' => $prodi->mahasiswa_count,
                'sisa_kuota' => $prodi->kuota - $prodi->mahasiswa_count,
                'persentase_terisi' => $prodi->kuota > 0 ? round(($prodi->mahasiswa_count / $prodi->kuota) * 100, 2) : 0,
                'fakultas' => $prodi->fakultas,
                'created_at' => $prodi->created_at,
                'updated_at' => $prodi->updated_at
            ];
            
            return response()->json([
                'success' => true,
                'message' => 'Data prodi berhasil diambil',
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
     * Display the specified prodi by kode
     * GET /api/prodi/kode/{kode}
     */
    public function showByKode($kode)
    {
        try {
            $prodi = Prodi::with('fakultas')
                ->withCount('mahasiswa')
                ->where('kode_prodi', $kode)
                ->first();
            
            if (!$prodi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Prodi dengan kode ' . $kode . ' tidak ditemukan'
                ], 404);
            }
            
            $data = [
                'id' => $prodi->id,
                'kode_prodi' => $prodi->kode_prodi,
                'nama_prodi' => $prodi->nama_prodi,
                'nama_lengkap' => $prodi->jenjang . ' ' . $prodi->nama_prodi,
                'jenjang' => $prodi->jenjang,
                'kaprodi' => $prodi->kaprodi,
                'kuota' => $prodi->kuota,
                'total_mahasiswa' => $prodi->mahasiswa_count,
                'sisa_kuota' => $prodi->kuota - $prodi->mahasiswa_count,
                'persentase_terisi' => $prodi->kuota > 0 ? round(($prodi->mahasiswa_count / $prodi->kuota) * 100, 2) : 0,
                'fakultas' => $prodi->fakultas
            ];
            
            return response()->json([
                'success' => true,
                'message' => 'Data prodi berhasil diambil',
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
     * Get mahasiswa list by prodi
     * GET /api/prodi/{id}/mahasiswa
     */
    public function mahasiswa($id, Request $request)
    {
        try {
            $prodi = Prodi::find($id);
            
            if (!$prodi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Prodi tidak ditemukan'
                ], 404);
            }
            
            $perPage = $request->get('per_page', 15);
            $status = $request->get('status');
            $angkatan = $request->get('angkatan');
            
            $query = $prodi->mahasiswa();
            
            if ($status) {
                $query->where('status', $status);
            }
            
            if ($angkatan) {
                $query->where('angkatan', $angkatan);
            }
            
            $mahasiswa = $query->orderBy('nim')->paginate($perPage);
            
            return response()->json([
                'success' => true,
                'message' => 'Data mahasiswa prodi berhasil diambil',
                'prodi' => [
                    'id' => $prodi->id,
                    'nama_prodi' => $prodi->jenjang . ' ' . $prodi->nama_prodi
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
     * Store a newly created prodi
     * POST /api/prodi
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'fakultas_id' => 'required|exists:fakultas,id',
                'kode_prodi' => 'required|unique:prodi,kode_prodi|max:10',
                'nama_prodi' => 'required|max:100',
                'jenjang' => 'required|in:D3,D4,S1,S2,S3',
                'kaprodi' => 'nullable|max:100',
                'kuota' => 'required|integer|min:0'
            ], [
                'fakultas_id.required' => 'Fakultas wajib dipilih',
                'fakultas_id.exists' => 'Fakultas tidak valid',
                'kode_prodi.required' => 'Kode prodi wajib diisi',
                'kode_prodi.unique' => 'Kode prodi sudah terdaftar',
                'nama_prodi.required' => 'Nama prodi wajib diisi',
                'jenjang.required' => 'Jenjang wajib dipilih',
                'jenjang.in' => 'Jenjang tidak valid',
                'kuota.required' => 'Kuota wajib diisi',
                'kuota.min' => 'Kuota minimal 0'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $prodi = Prodi::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Prodi berhasil ditambahkan',
                'data' => $prodi->load('fakultas')
            ], 201);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified prodi
     * PUT /api/prodi/{id}
     */
    public function update(Request $request, $id)
    {
        try {
            $prodi = Prodi::find($id);

            if (!$prodi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Prodi tidak ditemukan'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'fakultas_id' => 'required|exists:fakultas,id',
                'kode_prodi' => 'required|max:10|unique:prodi,kode_prodi,' . $id,
                'nama_prodi' => 'required|max:100',
                'jenjang' => 'required|in:D3,D4,S1,S2,S3',
                'kuota' => 'required|integer|min:0'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $prodi->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Prodi berhasil diupdate',
                'data' => $prodi->load('fakultas')
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified prodi
     * DELETE /api/prodi/{id}
     */
    public function destroy($id)
    {
        try {
            $prodi = Prodi::find($id);

            if (!$prodi) {
                return response()->json([
                    'success' => false,
                    'message' => 'Prodi tidak ditemukan'
                ], 404);
            }

            // Check if prodi has mahasiswa
            if ($prodi->mahasiswa()->count() > 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Prodi tidak dapat dihapus karena masih memiliki ' . $prodi->mahasiswa()->count() . ' mahasiswa'
                ], 422);
            }

            $prodi->delete();

            return response()->json([
                'success' => true,
                'message' => 'Prodi berhasil dihapus'
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}