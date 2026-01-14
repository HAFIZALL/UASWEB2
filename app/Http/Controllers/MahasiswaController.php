<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\Fakultas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MahasiswaExport;
use App\Imports\MahasiswaImport;
use Barryvdh\DomPDF\Facade\Pdf;
use Yajra\DataTables\Facades\DataTables;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prodi = Prodi::with('fakultas')->orderBy('nama_prodi')->get();
        $fakultas = Fakultas::orderBy('nama_fakultas')->get();
        
        return view('mahasiswa.index', compact('prodi', 'fakultas'));
    }

    /**
     * Get data for DataTables (AJAX)
     */
    public function getData(Request $request)
    {
        if ($request->ajax()) {
            $query = Mahasiswa::with(['prodi.fakultas'])->select('mahasiswa.*');

            // Filter by prodi
            if ($request->filled('prodi_id')) {
                $query->where('prodi_id', $request->prodi_id);
            }

            // Filter by status
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }

            // Filter by angkatan
            if ($request->filled('angkatan')) {
                $query->where('angkatan', $request->angkatan);
            }

            // Filter by gender
            if ($request->filled('jenis_kelamin')) {
                $query->where('jenis_kelamin', $request->jenis_kelamin);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('prodi_nama', function ($row) {
                    return $row->prodi->nama_prodi ?? '-';
                })
                ->addColumn('fakultas_nama', function ($row) {
                    return $row->prodi->fakultas->nama_fakultas ?? '-';
                })
                ->addColumn('foto_display', function ($row) {
                    $fotoUrl = $row->foto_url;
                    return '<img src="' . $fotoUrl . '" alt="Foto" class="rounded-circle" width="50" height="50" style="object-fit: cover;" onerror="this.src=\''.asset('images/default-avatar.png').'\'">';
                })
                ->addColumn('status_badge', function ($row) {
                    $color = $row->status_badge_color;
                    return '<span class="badge bg-' . $color . '">' . strtoupper($row->status) . '</span>';
                })
                ->addColumn('action', function ($row) {
                    return '
                        <div class="btn-group" role="group">
                            <button type="button" class="btn btn-sm btn-info btn-detail" data-id="' . $row->id . '" title="Detail">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-warning btn-edit" data-id="' . $row->id . '" title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="' . $row->id . '" data-nama="' . $row->nama . '" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    ';
                })
                ->rawColumns(['foto_display', 'status_badge', 'action'])
                ->make(true);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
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
            'status' => 'required|in:aktif,cuti,lulus,dropout,non-aktif',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,jfif|max:2048',
        ], [
            'nim.required' => 'NIM wajib diisi',
            'nim.unique' => 'NIM sudah terdaftar',
            'email.unique' => 'Email sudah terdaftar',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini',
            'foto.image' => 'File harus berupa gambar',
            'foto.mimes' => 'Format foto harus jpeg, png, jpg, atau jfif',
            'foto.max' => 'Ukuran foto maksimal 2MB',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->except('foto');

        // Handle foto upload - SIMPEL, LANGSUNG KE PUBLIC
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto');
            
            // Buat folder jika belum ada
            $uploadPath = public_path('uploads/mahasiswa');
            if (!File::isDirectory($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true);
            }
            
            // Generate nama file
            $filename = time() . '_' . $request->nim . '.' . $foto->getClientOriginalExtension();
            
            // Pindahkan file
            $foto->move($uploadPath, $filename);
            
            // Simpan path relatif dari public
            $data['foto'] = 'uploads/mahasiswa/' . $filename;
        }

        $mahasiswa = Mahasiswa::create($data);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Data mahasiswa berhasil ditambahkan',
                'data' => $mahasiswa->load('prodi.fakultas')
            ]);
        }

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $mahasiswa = Mahasiswa::with(['prodi.fakultas'])->findOrFail($id);

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $mahasiswa
            ]);
        }

        return view('mahasiswa.show', compact('mahasiswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $prodi = Prodi::with('fakultas')->orderBy('nama_prodi')->get();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'data' => $mahasiswa,
                'prodi' => $prodi
            ]);
        }

        return view('mahasiswa.edit', compact('mahasiswa', 'prodi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'nim' => 'required|max:20|unique:mahasiswa,nim,' . $id,
            'nama' => 'required|max:100',
            'tempat_lahir' => 'required|max:50',
            'tanggal_lahir' => 'required|date|before:today',
            'jenis_kelamin' => 'required|in:L,P',
            'email' => 'required|email|max:100|unique:mahasiswa,email,' . $id,
            'no_hp' => 'required|max:20',
            'angkatan' => 'required|integer|min:2000|max:' . (date('Y') + 1),
            'alamat' => 'required',
            'prodi_id' => 'required|exists:prodi,id',
            'status' => 'required|in:aktif,cuti,lulus,dropout,non-aktif',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,jfif|max:2048',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors()
                ], 422);
            }
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $request->except('foto');

        // Handle foto upload
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($mahasiswa->foto && file_exists(public_path($mahasiswa->foto))) {
                @unlink(public_path($mahasiswa->foto));
            }

            $foto = $request->file('foto');
            
            // Buat folder jika belum ada
            $uploadPath = public_path('uploads/mahasiswa');
            if (!File::isDirectory($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true);
            }
            
            // Generate nama file
            $filename = time() . '_' . $request->nim . '.' . $foto->getClientOriginalExtension();
            
            // Pindahkan file
            $foto->move($uploadPath, $filename);
            
            // Simpan path relatif dari public
            $data['foto'] = 'uploads/mahasiswa/' . $filename;
        }

        $mahasiswa->update($data);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Data mahasiswa berhasil diupdate',
                'data' => $mahasiswa->load('prodi.fakultas')
            ]);
        }

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        // Delete foto if exists
        if ($mahasiswa->foto && file_exists(public_path($mahasiswa->foto))) {
            @unlink(public_path($mahasiswa->foto));
        }

        $mahasiswa->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Data mahasiswa berhasil dihapus'
            ]);
        }

        return redirect()->route('mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus');
    }

    /**
     * Export data to Excel
     */
    public function export(Request $request)
    {
        return Excel::download(
            new MahasiswaExport($request->all()), 
            'data_mahasiswa_' . date('YmdHis') . '.xlsx'
        );
    }

    /**
     * Import data from Excel
     */
    public function import(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|mimes:xlsx,xls,csv|max:5120'
        ], [
            'file.required' => 'File wajib diupload',
            'file.mimes' => 'File harus berformat Excel (xlsx, xls, csv)',
            'file.max' => 'Ukuran file maksimal 5MB'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $import = new MahasiswaImport();
            Excel::import($import, $request->file('file'));

            return response()->json([
                'success' => true,
                'message' => 'Data mahasiswa berhasil diimport'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download template import
     */
    public function downloadTemplate()
    {
        $filepath = public_path('templates/template_import_mahasiswa.xlsx');
        
        if (!file_exists($filepath)) {
            return redirect()->back()->with('error', 'Template tidak ditemukan');
        }
        
        return response()->download($filepath);
    }

    /**
     * Generate PDF for single mahasiswa
     */
    public function generatePdf($id)
    {
        $mahasiswa = Mahasiswa::with(['prodi.fakultas'])->findOrFail($id);
        
        $pdf = Pdf::loadView('mahasiswa.pdf', compact('mahasiswa'));
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('biodata_mahasiswa_' . $mahasiswa->nim . '.pdf');
    }

    /**
     * Generate PDF for all mahasiswa
     */
    public function generatePdfAll(Request $request)
    {
        $query = Mahasiswa::with(['prodi.fakultas']);

        // Apply filters
        if ($request->filled('prodi_id')) {
            $query->where('prodi_id', $request->prodi_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('angkatan')) {
            $query->where('angkatan', $request->angkatan);
        }

        $mahasiswa = $query->orderBy('nim')->get();
        
        $pdf = Pdf::loadView('mahasiswa.pdf-all', compact('mahasiswa'));
        $pdf->setPaper('A4', 'landscape');
        
        return $pdf->download('data_mahasiswa_' . date('YmdHis') . '.pdf');
    }
}