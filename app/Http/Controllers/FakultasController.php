<?php
namespace App\Http\Controllers;

use App\Models\Fakultas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;

class FakultasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('fakultas.index');
    }

    /**
     * Get data for DataTables (AJAX)
     * FIXED: Pastikan withCount selalu digunakan dan data dikembalikan dengan benar
     */
    public function getData(Request $request)
    {
        if ($request->ajax()) {
            // Gunakan withCount untuk menghitung prodi dan mahasiswa
            $query = Fakultas::withCount(['prodi', 'mahasiswa'])
                ->select('fakultas.*');

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('total_prodi', function ($row) {
                    // FIXED: Gunakan accessor yang otomatis pakai prodi_count
                    return $row->jumlah_prodi;
                })
                ->addColumn('total_mahasiswa', function ($row) {
                    // FIXED: Gunakan accessor yang otomatis pakai mahasiswa_count
                    return $row->total_mahasiswa;
                })
                ->addColumn('dekan', function ($row) {
                    return $row->dekan ?? '-';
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
                            <button type="button" class="btn btn-danger btn-delete" data-id="' . $row->id . '" data-nama="' . $row->nama_fakultas . '" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_fakultas' => 'required|unique:fakultas,kode_fakultas|max:10',
            'nama_fakultas' => 'required|max:100',
            'deskripsi' => 'nullable',
            'dekan' => 'nullable|max:100',
        ], [
            'kode_fakultas.required' => 'Kode fakultas wajib diisi',
            'kode_fakultas.unique' => 'Kode fakultas sudah terdaftar',
            'nama_fakultas.required' => 'Nama fakultas wajib diisi',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $fakultas = Fakultas::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data fakultas berhasil ditambahkan',
            'data' => $fakultas
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $fakultas = Fakultas::withCount(['prodi', 'mahasiswa'])
            ->with('prodi')
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $fakultas
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $fakultas = Fakultas::findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $fakultas
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $fakultas = Fakultas::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'kode_fakultas' => 'required|max:10|unique:fakultas,kode_fakultas,' . $id,
            'nama_fakultas' => 'required|max:100',
            'deskripsi' => 'nullable',
            'dekan' => 'nullable|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $fakultas->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data fakultas berhasil diupdate',
            'data' => $fakultas
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $fakultas = Fakultas::findOrFail($id);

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
            'message' => 'Data fakultas berhasil dihapus'
        ]);
    }
}