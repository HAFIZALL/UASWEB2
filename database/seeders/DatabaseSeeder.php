<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Fakultas;
use App\Models\Prodi;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        Fakultas::truncate();
        Prodi::truncate();
        Mahasiswa::truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // ======================
        // Fakultas
        // ======================
        $fakultas = [
            ['kode_fakultas' => 'FT', 'nama_fakultas' => 'Fakultas Teknik', 'dekan' => 'Dr. Ahmad Fauzi, M.T.'],
            ['kode_fakultas' => 'FE', 'nama_fakultas' => 'Fakultas Ekonomi', 'dekan' => 'Prof. Dr. Sri Wahyuni, M.M.'],
            ['kode_fakultas' => 'FH', 'nama_fakultas' => 'Fakultas Hukum', 'dekan' => 'Dr. Budi Santoso, S.H., M.H.'],
        ];

        foreach ($fakultas as $f) {
            Fakultas::create($f);
        }

        // ======================
        // Prodi
        // ======================
        $prodi = [
            ['fakultas_id' => 1, 'kode_prodi' => 'TI', 'nama_prodi' => 'Teknik Informatika', 'jenjang' => 'S1', 'kaprodi' => 'Dr. Eko Prasetyo, M.Kom.', 'kuota' => 120],
            ['fakultas_id' => 1, 'kode_prodi' => 'SI', 'nama_prodi' => 'Sistem Informasi', 'jenjang' => 'S1', 'kaprodi' => 'Ir. Dwi Lestari, M.T.', 'kuota' => 100],
            ['fakultas_id' => 1, 'kode_prodi' => 'TE', 'nama_prodi' => 'Teknik Elektro', 'jenjang' => 'S1', 'kaprodi' => 'Dr. Agus Widodo, M.T.', 'kuota' => 80],
            ['fakultas_id' => 2, 'kode_prodi' => 'AK', 'nama_prodi' => 'Akuntansi', 'jenjang' => 'S1', 'kaprodi' => 'Dra. Siti Nurjannah, M.Ak.', 'kuota' => 150],
            ['fakultas_id' => 2, 'kode_prodi' => 'MN', 'nama_prodi' => 'Manajemen', 'jenjang' => 'S1', 'kaprodi' => 'Dr. Hendra Gunawan, M.M.', 'kuota' => 140],
            ['fakultas_id' => 3, 'kode_prodi' => 'HK', 'nama_prodi' => 'Ilmu Hukum', 'jenjang' => 'S1', 'kaprodi' => 'Dr. Bambang Suryadi, S.H., M.H.', 'kuota' => 90],
        ];

        foreach ($prodi as $p) {
            Prodi::create($p);
        }

        // ======================
        // Mahasiswa (50 dummy)
        // ======================
        $names = ['Ahmad', 'Budi', 'Citra', 'Dewi', 'Eko', 'Fitri', 'Guntur', 'Hesti', 'Indra', 'Joko', 'Kartika', 'Lina', 'Made', 'Nina', 'Oki', 'Putri', 'Raka', 'Sari', 'Tono', 'Umi'];
        $lastNames = ['Pratama', 'Santoso', 'Wijaya', 'Saputra', 'Kusuma', 'Wibowo', 'Permana', 'Hidayat', 'Nugroho', 'Raharja'];
        $cities = ['Jakarta', 'Bandung', 'Surabaya', 'Semarang', 'Yogyakarta', 'Medan', 'Makassar', 'Palembang', 'Malang', 'Denpasar'];

        for ($i = 1; $i <= 50; $i++) {
            $angkatan = rand(2020, 2024);
            $nama = $names[array_rand($names)] . ' ' . $lastNames[array_rand($lastNames)];
            $nim = $angkatan . str_pad($i, 4, '0', STR_PAD_LEFT);

            Mahasiswa::create([
                'nim' => $nim,
                'nama' => $nama,
                'tempat_lahir' => $cities[array_rand($cities)],
                'tanggal_lahir' => date('Y-m-d', strtotime('-' . rand(18, 25) . ' years')),
                'jenis_kelamin' => rand(0, 1) ? 'L' : 'P',
                'email' => strtolower(str_replace(' ', '.', $nama)) . $nim . '@student.ac.id',
                'no_hp' => '08' . rand(1000000000, 9999999999),
                'angkatan' => $angkatan,
                'alamat' => 'Jl. ' . $cities[array_rand($cities)] . ' No. ' . rand(1, 100),
                'prodi_id' => rand(1, 6),
                'status' => ['aktif', 'aktif', 'aktif', 'cuti', 'lulus'][rand(0, 4)],
            ]);
        }

        // ======================
        // USER (ADMIN & MAHASISWA)
        // ======================
        $this->call([
            UserSeeder::class,
        ]);
    }
}
