<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\Fakultas;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Dashboard Admin
     */
    public function admin()
    {
        // Total counts
        $totalMahasiswa = Mahasiswa::count();
        $totalProdi = Prodi::count();
        $totalFakultas = Fakultas::count();

        // Mahasiswa per Prodi
        $mahasiswaPerProdi = Prodi::withCount('mahasiswa')
            ->with('fakultas')
            ->orderBy('mahasiswa_count', 'desc')
            ->get()
            ->map(function($prodi) {
                return [
                    'nama' => $prodi->jenjang . ' ' . $prodi->nama_prodi,
                    'jumlah' => $prodi->mahasiswa_count,
                    'fakultas' => $prodi->fakultas->nama_fakultas ?? '-'
                ];
            });

        // Mahasiswa per Gender
        $mahasiswaPerGender = Mahasiswa::select('jenis_kelamin', DB::raw('count(*) as total'))
            ->groupBy('jenis_kelamin')
            ->get()
            ->map(function($item) {
                return [
                    'gender' => $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
                    'jumlah' => $item->total
                ];
            });

        // Mahasiswa per Angkatan
        $mahasiswaPerAngkatan = Mahasiswa::select('angkatan', DB::raw('count(*) as total'))
            ->groupBy('angkatan')
            ->orderBy('angkatan', 'desc')
            ->get()
            ->map(function($item) {
                return [
                    'angkatan' => $item->angkatan,
                    'jumlah' => $item->total
                ];
            });

        // Mahasiswa per Status
        $mahasiswaPerStatus = Mahasiswa::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->get()
            ->map(function($item) {
                return [
                    'status' => ucfirst($item->status),
                    'jumlah' => $item->total
                ];
            });

        // Mahasiswa Terbaru (5 terakhir)
        $mahasiswaTerbaru = Mahasiswa::with('prodi.fakultas')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.admin', compact(
            'totalMahasiswa',
            'totalProdi',
            'totalFakultas',
            'mahasiswaPerProdi',
            'mahasiswaPerGender',
            'mahasiswaPerAngkatan',
            'mahasiswaPerStatus',
            'mahasiswaTerbaru'
        ));
    }

    /**
     * Get Dashboard Data (AJAX untuk realtime update)
     */
    public function getDashboardData()
    {
        $data = [
            'totalMahasiswa' => Mahasiswa::count(),
            'totalProdi' => Prodi::count(),
            'totalFakultas' => Fakultas::count(),
            
            'mahasiswaPerProdi' => Prodi::withCount('mahasiswa')
                ->with('fakultas')
                ->orderBy('mahasiswa_count', 'desc')
                ->get()
                ->map(function($prodi) {
                    return [
                        'nama' => $prodi->jenjang . ' ' . $prodi->nama_prodi,
                        'jumlah' => $prodi->mahasiswa_count,
                    ];
                }),

            'mahasiswaPerGender' => Mahasiswa::select('jenis_kelamin', DB::raw('count(*) as total'))
                ->groupBy('jenis_kelamin')
                ->get()
                ->map(function($item) {
                    return [
                        'gender' => $item->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan',
                        'jumlah' => $item->total
                    ];
                }),

            'mahasiswaPerAngkatan' => Mahasiswa::select('angkatan', DB::raw('count(*) as total'))
                ->groupBy('angkatan')
                ->orderBy('angkatan', 'desc')
                ->get()
                ->map(function($item) {
                    return [
                        'angkatan' => $item->angkatan,
                        'jumlah' => $item->total
                    ];
                }),

            'mahasiswaPerStatus' => Mahasiswa::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->get()
                ->map(function($item) {
                    return [
                        'status' => ucfirst($item->status),
                        'jumlah' => $item->total
                    ];
                }),

            'mahasiswaTerbaru' => Mahasiswa::with('prodi.fakultas')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(),
            
            // ID mahasiswa terakhir untuk deteksi mahasiswa baru
            'lastMahasiswaId' => Mahasiswa::max('id')
        ];

        return response()->json($data);
    }
    
    /**
     * Check for new mahasiswa (untuk notifikasi)
     */
    public function checkNewMahasiswa(Request $request)
    {
        $lastId = $request->input('last_id', 0);
        
        $newMahasiswa = Mahasiswa::with('prodi')
            ->where('id', '>', $lastId)
            ->orderBy('id', 'desc')
            ->first();
        
        if ($newMahasiswa) {
            return response()->json([
                'hasNew' => true,
                'mahasiswa' => [
                    'id' => $newMahasiswa->id,
                    'nim' => $newMahasiswa->nim,
                    'nama' => $newMahasiswa->nama,
                    'prodi' => $newMahasiswa->prodi->nama_prodi ?? '-',
                    'angkatan' => $newMahasiswa->angkatan
                ]
            ]);
        }
        
        return response()->json(['hasNew' => false]);
    }

    /**
     * Dashboard Mahasiswa
     */
    public function mahasiswa()
    {
        return view('dashboard.mahasiswa');
    }
}