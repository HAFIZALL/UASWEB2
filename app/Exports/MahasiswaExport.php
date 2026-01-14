<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MahasiswaExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = Mahasiswa::with(['prodi.fakultas']);

        // Apply filters
        if (isset($this->filters['prodi_id']) && $this->filters['prodi_id']) {
            $query->where('prodi_id', $this->filters['prodi_id']);
        }

        if (isset($this->filters['status']) && $this->filters['status']) {
            $query->where('status', $this->filters['status']);
        }

        if (isset($this->filters['angkatan']) && $this->filters['angkatan']) {
            $query->where('angkatan', $this->filters['angkatan']);
        }

        return $query->orderBy('nim')->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'NO',
            'NIM',
            'NAMA LENGKAP',
            'TEMPAT LAHIR',
            'TANGGAL LAHIR',
            'JENIS KELAMIN',
            'EMAIL',
            'NO HP',
            'ALAMAT',
            'PROGRAM STUDI',
            'FAKULTAS',
            'ANGKATAN',
            'STATUS',
        ];
    }

    /**
     * @param mixed $mahasiswa
     * @return array
     */
    public function map($mahasiswa): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $mahasiswa->nim,
            $mahasiswa->nama,
            $mahasiswa->tempat_lahir,
            $mahasiswa->tanggal_lahir ? $mahasiswa->tanggal_lahir->format('d-m-Y') : '-',
            $mahasiswa->jenis_kelamin_lengkap,
            $mahasiswa->email,
            $mahasiswa->no_hp,
            $mahasiswa->alamat,
            $mahasiswa->prodi->nama_lengkap ?? '-',
            $mahasiswa->prodi->fakultas->nama_fakultas ?? '-',
            $mahasiswa->angkatan,
            strtoupper($mahasiswa->status),
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4']
                ],
                'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true],
            ],
        ];
    }

    /**
     * @return array
     */
    public function columnWidths(): array
    {
        return [
            'A' => 5,  // NO
            'B' => 15, // NIM
            'C' => 30, // NAMA
            'D' => 20, // TEMPAT LAHIR
            'E' => 15, // TANGGAL LAHIR
            'F' => 15, // JENIS KELAMIN
            'G' => 30, // EMAIL
            'H' => 15, // NO HP
            'I' => 40, // ALAMAT
            'J' => 30, // PRODI
            'K' => 25, // FAKULTAS
            'L' => 10, // ANGKATAN
            'M' => 12, // STATUS
        ];
    }
}