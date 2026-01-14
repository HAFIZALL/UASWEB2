<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Biodata Mahasiswa - {{ $mahasiswa->nim }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #333;
            padding-bottom: 10px;
        }
        .header h2 {
            margin: 5px 0;
            color: #333;
        }
        .header p {
            margin: 3px 0;
            color: #666;
        }
        .photo-section {
            text-align: center;
            margin: 20px 0;
        }
        .photo-section img {
            width: 150px;
            height: 180px;
            border: 2px solid #333;
            object-fit: cover;
        }
        .info-section {
            margin: 20px 0;
        }
        .info-title {
            background-color: #4472C4;
            color: white;
            padding: 8px;
            font-weight: bold;
            margin-top: 20px;
        }
        table {
            width: 100%;
            margin-top: 10px;
        }
        table tr td {
            padding: 5px 10px;
            vertical-align: top;
        }
        table tr td:first-child {
            width: 35%;
            font-weight: bold;
        }
        table tr td:nth-child(2) {
            width: 5%;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 15px;
            border-radius: 3px;
            font-weight: bold;
            color: white;
        }
        .status-aktif { background-color: #28a745; }
        .status-cuti { background-color: #ffc107; color: #000; }
        .status-lulus { background-color: #17a2b8; }
        .status-dropout { background-color: #dc3545; }
        .status-non-aktif { background-color: #6c757d; }
        .footer {
            margin-top: 50px;
            text-align: right;
        }
        .signature {
            margin-top: 60px;
            text-align: center;
        }
        .signature-line {
            border-top: 1px solid #000;
            width: 200px;
            margin: 0 auto;
        }
    </style>
</head>
<body>
    {{-- Header --}}
    <div class="header">
        <h2>BIODATA MAHASISWA</h2>
        <p>Sistem Informasi Akademik</p>
        <p>Universitas XYZ</p>
    </div>

    {{-- Photo --}}
    <div class="photo-section">
        <img src="{{ public_path('storage/' . $mahasiswa->foto) }}" alt="Foto Mahasiswa">
    </div>

    {{-- Personal Information --}}
    <div class="info-section">
        <div class="info-title">INFORMASI PRIBADI</div>
        <table>
            <tr>
                <td>Nomor Induk Mahasiswa (NIM)</td>
                <td>:</td>
                <td>{{ $mahasiswa->nim }}</td>
            </tr>
            <tr>
                <td>Nama Lengkap</td>
                <td>:</td>
                <td>{{ $mahasiswa->nama }}</td>
            </tr>
            <tr>
                <td>Tempat, Tanggal Lahir</td>
                <td>:</td>
                <td>{{ $mahasiswa->tempat_tanggal_lahir }}</td>
            </tr>
            <tr>
                <td>Umur</td>
                <td>:</td>
                <td>{{ $mahasiswa->umur }} tahun</td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td>{{ $mahasiswa->jenis_kelamin_lengkap }}</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>:</td>
                <td>{{ $mahasiswa->email }}</td>
            </tr>
            <tr>
                <td>No. HP</td>
                <td>:</td>
                <td>{{ $mahasiswa->no_hp }}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td>{{ $mahasiswa->alamat }}</td>
            </tr>
        </table>
    </div>

    {{-- Academic Information --}}
    <div class="info-section">
        <div class="info-title">INFORMASI AKADEMIK</div>
        <table>
            <tr>
                <td>Program Studi</td>
                <td>:</td>
                <td>{{ $mahasiswa->prodi->nama_lengkap }}</td>
            </tr>
            <tr>
                <td>Fakultas</td>
                <td>:</td>
                <td>{{ $mahasiswa->prodi->fakultas->nama_fakultas }}</td>
            </tr>
            <tr>
                <td>Angkatan</td>
                <td>:</td>
                <td>{{ $mahasiswa->angkatan }}</td>
            </tr>
            <tr>
                <td>Status Mahasiswa</td>
                <td>:</td>
                <td>
                    <span class="status-badge status-{{ $mahasiswa->status }}">
                        {{ strtoupper($mahasiswa->status) }}
                    </span>
                </td>
            </tr>
        </table>
    </div>

    {{-- Footer --}}
    <div class="footer">
        <p>Dicetak pada: {{ date('d F Y, H:i') }} WIB</p>
    </div>

    <div class="signature">
        <p>Mengetahui,</p>
        <br><br><br>
        <div class="signature-line"></div>
        <p><strong>Kepala Bagian Akademik</strong></p>
    </div>
</body>
</html>