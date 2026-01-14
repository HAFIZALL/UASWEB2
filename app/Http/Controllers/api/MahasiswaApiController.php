<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class MahasiswaApiController extends Controller
{
    /**
     * Display a listing of mahasiswa
     * GET /api/mahasiswa
     * 
     * Query Params:
     * - per_page: jumlah data per halaman (default: 15)
     * - prodi_id: filter by prodi
     * - status: filter by status
     * - angkatan: filter by angkatan
     * - jenis_kelamin: filter by gender (L/P)
     */
    public function index(Request $request)
    {
        try {
            $perPage = $request->get('per_page', 15);
            $prodi_id = $request->get('prodi_id');
            $status = $request->get('status');
            $angkatan = $request->get('angkatan');
            $jenis_kelamin = $request->get('jenis_kelamin');
            
            $query = Mahasiswa::with(['prodi.fakultas']);
            
            // Apply filters
            if ($prodi_id) {
                $query->where('prodi_id', $prodi_id);
            }
            
            if ($status) {
                $query->where('status', $status);
            }
            
            if ($angkatan) {
                $query->where('angkatan', $angkatan);
            }
            
            if ($jenis_kelamin) {
                $query->where('jenis_kelamin', $jenis_kelamin);
            }
            
            $mahasiswa = $query->orderBy('nim')->paginate($perPage);
            
            return response()->json([
                'success' => true,
                'message' => 'Data mahasiswa berhasil diambil',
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
     * Display the specified mahasiswa by ID
     * GET /api/mahasiswa/{id}
     */
    public function show($id)
    {
        try {
            $mahasiswa = Mahasiswa::with(['prodi.fakultas'])->find($id);
            
            if (!$mahasiswa) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mahasiswa tidak ditemukan'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Data mahasiswa berhasil diambil',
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
     * Display the specified mahasiswa by NIM
     * GET /api/mahasiswa/nim/{nim}
     */
    public function showByNim($nim)
    {
        try {
            $mahasiswa = Mahasiswa::with(['prodi.fakultas'])
                ->where('nim', $nim)
                ->first();
            
            if (!$mahasiswa) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mahasiswa dengan NIM ' . $nim . ' tidak ditemukan'
                ], 404);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Data mahasiswa berhasil diambil',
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
     * Search mahasiswa
     * GET /api/mahasiswa/search?q=keyword
     */
    public function search(Request $request)
    {
        try {
            $query = $request->get('q');
            
            if (!$query) {
                return response()->json([
                    'success' => false,
                    'message' => 'Parameter pencarian (q) wajib diisi'
                ], 400);
            }
            
            $mahasiswa = Mahasiswa::with(['prodi.fakultas'])
                ->where('nama', 'LIKE', "%{$query}%")
                ->orWhere('nim', 'LIKE', "%{$query}%")
                ->orWhere('email', 'LIKE', "%{$query}%")
                ->orWhere('no_hp', 'LIKE', "%{$query}%")
                ->orderBy('nim')
                ->paginate(15);
            
            return response()->json([
                'success' => true,
                'message' => 'Pencarian berhasil',
                'query' => $query,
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
     * Get statistics
     * GET /api/mahasiswa/statistics
     */
    public function statistics(Request $request)
    {
        try {
            $prodi_id = $request->get('prodi_id');
            $angkatan = $request->get('angkatan');
            
            $query = Mahasiswa::query();
            
            if ($prodi_id) {
                $query->where('prodi_id', $prodi_id);
            }
            
            if ($angkatan) {
                $query->where('angkatan', $angkatan);
            }
            
            // Total mahasiswa
            $totalMahasiswa = $query->count();
            
            // Per status
            $perStatus = Mahasiswa::select('status', DB::raw('COUNT(*) as total'))
                ->when($prodi_id, function($q) use ($prodi_id) {
                    return $q->where('prodi_id', $prodi_id);
                })
                ->when($angkatan, function($q) use ($angkatan) {
                    return $q->where('angkatan', $angkatan);
                })
                ->groupBy('status')
                ->get();
            
            // Per gender
            $perGender = Mahasiswa::select('jenis_kelamin', DB::raw('COUNT(*) as total'))
                ->when($prodi_id, function($q) use ($prodi_id) {
                    return $q->where('prodi_id', $prodi_id);
                })
                ->when($angkatan, function($q) use ($angkatan) {
                    return $q->where('angkatan', $angkatan);
                })
                ->groupBy('jenis_kelamin')
                ->get()
                ->map(function($item) {
                    return [
                        'jenis_kelamin' => $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
                        'total' => $item->total
                    ];
                });
            
            // Per angkatan
            $perAngkatan = Mahasiswa::select('angkatan', DB::raw('COUNT(*) as total'))
                ->when($prodi_id, function($q) use ($prodi_id) {
                    return $q->where('prodi_id', $prodi_id);
                })
                ->groupBy('angkatan')
                ->orderBy('angkatan', 'desc')
                ->get();
            
            // Per prodi
            $perProdi = Mahasiswa::select('prodi_id', DB::raw('COUNT(*) as total'))
                ->with('prodi:id,nama_prodi,jenjang')
                ->when($angkatan, function($q) use ($angkatan) {
                    return $q->where('angkatan', $angkatan);
                })
                ->groupBy('prodi_id')
                ->orderBy('total', 'desc')
                ->get()
                ->map(function($item) {
                    return [
                        'prodi_id' => $item->prodi_id,
                        'nama_prodi' => $item->prodi->jenjang . ' ' . $item->prodi->nama_prodi,
                        'total' => $item->total
                    ];
                });
            
            return response()->json([
                'success' => true,
                'message' => 'Statistik berhasil diambil',
                'data' => [
                    'total_mahasiswa' => $totalMahasiswa,
                    'per_status' => $perStatus,
                    'per_gender' => $perGender,
                    'per_angkatan' => $perAngkatan,
                    'per_prodi' => $perProdi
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
     * Store a newly created mahasiswa
     * POST /api/mahasiswa
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'nim' => 'required|unique:mahasiswa,nim|max:20',
                'nama' => 'required|max:100',
                'tempat_lahir' => 'required|max:50',
                'tanggal_lahir' => 'required|date|before:today',
                'jenis_kelamin' => 'required|in:L,P',
                'email' => 'required|email|unique:mahasiswa,email|max:100',
                'no_hp' => 'required|max:20',
                'angkatan' => 'required|integer|min:2000|max:' . (date('Y') + 1),
                'alamat' => 'required',
                'prodi_id' => 'required|exists:prodi,id',
                'status' => 'required|in:aktif,cuti,lulus,dropout,non-aktif'
            ], [
                'nim.required' => 'NIM wajib diisi',
                'nim.unique' => 'NIM sudah terdaftar',
                'email.unique' => 'Email sudah terdaftar',
                'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini',
                'prodi_id.exists' => 'Prodi tidak valid'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $mahasiswa = Mahasiswa::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Mahasiswa berhasil ditambahkan',
                'data' => $mahasiswa->load(['prodi.fakultas'])
            ], 201);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified mahasiswa
     * PUT /api/mahasiswa/{id}
     */
    public function update(Request $request, $id)
    {
        try {
            $mahasiswa = Mahasiswa::find($id);

            if (!$mahasiswa) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mahasiswa tidak ditemukan'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'nim' => 'required|max:20|unique:mahasiswa,nim,' . $id,
                'nama' => 'required|max:100',
                'email' => 'required|email|max:100|unique:mahasiswa,email,' . $id,
                'prodi_id' => 'required|exists:prodi,id',
                'status' => 'required|in:aktif,cuti,lulus,dropout,non-aktif'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $mahasiswa->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Mahasiswa berhasil diupdate',
                'data' => $mahasiswa->load(['prodi.fakultas'])
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified mahasiswa
     * DELETE /api/mahasiswa/{id}
     */
    public function destroy($id)
    {
        try {
            $mahasiswa = Mahasiswa::find($id);

            if (!$mahasiswa) {
                return response()->json([
                    'success' => false,
                    'message' => 'Mahasiswa tidak ditemukan'
                ], 404);
            }

            $mahasiswa->delete();

            return response()->json([
                'success' => true,
                'message' => 'Mahasiswa berhasil dihapus'
            ], 200);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}