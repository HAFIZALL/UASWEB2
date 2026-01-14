<?php
namespace App\Http\Controllers;

use App\Models\Prodi;
use App\Models\Fakultas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class ProdiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fakultas = Fakultas::orderBy('nama_fakultas')->get();
        return view('prodi.index', compact('fakultas'));
    }

    /**
     * Get data for DataTables (AJAX)
     * FIXED: Konsistensi dalam penggunaan withCount
     */
    public function getData(Request $request)
    {
        if ($request->ajax()) {
            // Query dengan withCount untuk menghitung mahasiswa
            $query = Prodi::with('fakultas')
                ->withCount('mahasiswa')
                ->select('prodi.*');

            // Filter by fakultas
            if ($request->filled('fakultas_id')) {
                $query->where('fakultas_id', $request->fakultas_id);
            }

            // Filter by jenjang
            if ($request->filled('jenjang')) {
                $query->where('jenjang', $request->jenjang);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('fakultas_nama', function ($row) {
                    return $row->fakultas->nama_fakultas ?? '-';
                })
                ->addColumn('nama_lengkap', function ($row) {
                    return $row->jenjang . ' ' . $row->nama_prodi;
                })
                ->addColumn('total_mahasiswa', function ($row) {
                    // FIXED: Langsung gunakan mahasiswa_count dari withCount
                    return $row->mahasiswa_count ?? 0;
                })
                ->addColumn('kuota_badge', function ($row) {
                    // FIXED: Gunakan mahasiswa_count langsung
                    $mhs = $row->mahasiswa_count ?? 0;
                    $kuota = $row->kuota;
                    $percentage = $kuota > 0 ? ($mhs / $kuota) * 100 : 0;
                    
                    if ($percentage >= 90) {
                        $class = 'danger';
                    } elseif ($percentage >= 70) {
                        $class = 'warning';
                    } else {
                        $class = 'success';
                    }
                    
                    return '<span class="badge bg-' . $class . '">' . $mhs . ' / ' . $kuota . '</span>';
                })
                ->addColumn('action', function ($row) {
                    return '
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn btn-info text-white btn-detail" data-id="' . $row->id . '" title="Detail">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button type="button" class="btn btn-warning btn-edit" data-id="' . $row->id . '" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-danger btn-delete" data-id="' . $row->id . '" data-nama="' . htmlspecialchars($row->nama_prodi) . '" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    ';
                })
                ->rawColumns(['kuota_badge', 'action'])
                ->make(true);
        }
        
        // FIXED: Return empty response untuk non-ajax
        return response()->json(['error' => 'Invalid request'], 400);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fakultas_id' => 'required|exists:fakultas,id',
            'kode_prodi' => 'required|unique:prodi,kode_prodi|max:10',
            'nama_prodi' => 'required|max:100',
            'jenjang' => 'required|in:D3,D4,S1,S2,S3',
            'kaprodi' => 'nullable|max:100',
            'kuota' => 'required|integer|min:0',
        ], [
            'fakultas_id.required' => 'Fakultas wajib dipilih',
            'fakultas_id.exists' => 'Fakultas tidak valid',
            'kode_prodi.required' => 'Kode prodi wajib diisi',
            'kode_prodi.unique' => 'Kode prodi sudah terdaftar',
            'nama_prodi.required' => 'Nama prodi wajib diisi',
            'jenjang.required' => 'Jenjang wajib dipilih',
            'jenjang.in' => 'Jenjang tidak valid',
            'kuota.required' => 'Kuota wajib diisi',
            'kuota.integer' => 'Kuota harus berupa angka',
            'kuota.min' => 'Kuota minimal 0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $prodi = Prodi::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Data prodi berhasil ditambahkan',
                'data' => $prodi->load('fakultas')
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        try {
            $prodi = Prodi::with('fakultas')
                ->withCount('mahasiswa')
                ->findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $prodi
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        try {
            $prodi = Prodi::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $prodi
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ], 404);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $prodi = Prodi::findOrFail($id);

            $validator = Validator::make($request->all(), [
                'fakultas_id' => 'required|exists:fakultas,id',
                'kode_prodi' => 'required|max:10|unique:prodi,kode_prodi,' . $id,
                'nama_prodi' => 'required|max:100',
                'jenjang' => 'required|in:D3,D4,S1,S2,S3',
                'kaprodi' => 'nullable|max:100',
                'kuota' => 'required|integer|min:0',
            ], [
                'fakultas_id.required' => 'Fakultas wajib dipilih',
                'fakultas_id.exists' => 'Fakultas tidak valid',
                'kode_prodi.required' => 'Kode prodi wajib diisi',
                'kode_prodi.unique' => 'Kode prodi sudah terdaftar',
                'nama_prodi.required' => 'Nama prodi wajib diisi',
                'jenjang.required' => 'Jenjang wajib dipilih',
                'kuota.required' => 'Kuota wajib diisi',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }

            $prodi->update($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Data prodi berhasil diupdate',
                'data' => $prodi->load('fakultas')
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate data: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $prodi = Prodi::findOrFail($id);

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
                'message' => 'Data prodi berhasil dihapus'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus data: ' . $e->getMessage()
            ], 500);
        }
    }
}