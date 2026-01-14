<?php

namespace App\Imports;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Carbon\Carbon;

class MahasiswaImport implements ToCollection, WithHeadingRow
{
    protected $rowCount = 0;

    /**
     * @param Collection $collection
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Skip if NIM is empty
            if (empty($row['nim'])) {
                continue;
            }

            // Parse tanggal lahir
            $tanggalLahir = $this->parseTanggal($row['tanggal_lahir']);

            // Get prodi by kode_prodi
            $prodi = Prodi::where('kode_prodi', $row['kode_prodi'])->first();

            if (!$prodi) {
                continue; // Skip if prodi not found
            }

            // Parse jenis kelamin
            $jenisKelamin = strtoupper(substr($row['jenis_kelamin'], 0, 1));
            if (!in_array($jenisKelamin, ['L', 'P'])) {
                $jenisKelamin = 'L';
            }

            // Parse status
            $status = strtolower($row['status'] ?? 'aktif');
            if (!in_array($status, ['aktif', 'cuti', 'lulus', 'dropout', 'non-aktif'])) {
                $status = 'aktif';
            }

            // Create or update mahasiswa
            Mahasiswa::updateOrCreate(
                ['nim' => $row['nim']],
                [
                    'nama' => $row['nama'],
                    'tempat_lahir' => $row['tempat_lahir'],
                    'tanggal_lahir' => $tanggalLahir,
                    'jenis_kelamin' => $jenisKelamin,
                    'email' => $row['email'],
                    'no_hp' => $row['no_hp'],
                    'alamat' => $row['alamat'],
                    'prodi_id' => $prodi->id,
                    'angkatan' => $row['angkatan'],
                    'status' => $status,
                ]
            );

            $this->rowCount++;
        }
    }

    /**
     * Parse tanggal dari berbagai format
     * 
     * @param mixed $tanggal
     * @return string|null
     */
    private function parseTanggal($tanggal)
    {
        if (empty($tanggal)) {
            return null;
        }

        try {
            // If it's a number (Excel date serial)
            if (is_numeric($tanggal)) {
                return Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($tanggal))
                    ->format('Y-m-d');
            }

            // Try to parse as date string
            $formats = [
                'Y-m-d',
                'd-m-Y',
                'd/m/Y',
                'm/d/Y',
                'Y/m/d'
            ];

            foreach ($formats as $format) {
                try {
                    $date = Carbon::createFromFormat($format, $tanggal);
                    if ($date) {
                        return $date->format('Y-m-d');
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }

            // Last resort - try parse
            return Carbon::parse($tanggal)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get row count
     * 
     * @return int
     */
    public function getRowCount()
    {
        return $this->rowCount;
    }

    /**
     * Specify the heading row
     * 
     * @return int
     */
    public function headingRow(): int
    {
        return 1;
    }
}