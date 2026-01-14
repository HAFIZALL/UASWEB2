{{-- ============================================ --}}
{{-- resources/views/mahasiswa/index.blade.php --}}
{{-- Halaman Utama Data Mahasiswa dengan AJAX DataTables --}}
{{-- ============================================ --}}
@extends('layouts.app')

@section('title', 'Data Mahasiswa')
@section('page-title', 'Data Mahasiswa')

@section('content')
<div class="container-fluid">
    
    {{-- Statistics Cards --}}
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Mahasiswa</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="total-mahasiswa">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Mahasiswa Aktif</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="mahasiswa-aktif">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-check fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Program Studi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $prodi->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-graduation-cap fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Fakultas</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $fakultas->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-building fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Filter & Action Section --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-filter"></i> Filter & Aksi
            </h6>
        </div>
        <div class="card-body">
            {{-- Filter Row --}}
            <div class="row mb-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-university"></i> Filter Prodi
                    </label>
                    <select class="form-select form-control" id="filter-prodi">
                        <option value="">Semua Prodi</option>
                        @foreach($prodi as $p)
                            <option value="{{ $p->id }}">{{ $p->nama_prodi }} - {{ $p->fakultas->nama_fakultas }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label fw-bold">
                        <i class="fas fa-info-circle"></i> Filter Status
                    </label>
                    <select class="form-select form-control" id="filter-status">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="cuti">Cuti</option>
                        <option value="lulus">Lulus</option>
                        <option value="dropout">Dropout</option>
                        <option value="non-aktif">Non-Aktif</option>
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label fw-bold">
                        <i class="fas fa-calendar"></i> Filter Angkatan
                    </label>
                    <select class="form-select form-control" id="filter-angkatan">
                        <option value="">Semua Angkatan</option>
                        @for($year = date('Y'); $year >= 2015; $year--)
                            <option value="{{ $year }}">{{ $year }}</option>
                        @endfor
                    </select>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label fw-bold">
                        <i class="fas fa-venus-mars"></i> Jenis Kelamin
                    </label>
                    <select class="form-select form-control" id="filter-gender">
                        <option value="">Semua</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-primary flex-fill" id="btn-filter">
                            <i class="fas fa-search"></i> Filter
                        </button>
                        <button type="button" class="btn btn-secondary" id="btn-reset">
                            <i class="fas fa-redo"></i> Reset
                        </button>
                    </div>
                </div>
            </div>
            
            {{-- Action Buttons Row --}}
            <div class="row">
                <div class="col-12">
                    <div class="btn-toolbar" role="toolbar">
                        <div class="btn-group me-2 mb-2" role="group">
                            <button type="button" class="btn btn-success" id="btn-add">
                                <i class="fas fa-plus-circle"></i> Tambah Mahasiswa
                            </button>
                        </div>
                        
                        <div class="btn-group me-2 mb-2" role="group">
                            <button type="button" class="btn btn-info text-white" id="btn-import">
                                <i class="fas fa-file-import"></i> Import Excel
                            </button>
                            <button type="button" class="btn btn-warning" id="btn-export">
                                <i class="fas fa-file-export"></i> Export Excel
                            </button>
                        </div>
                        
                        <div class="btn-group me-2 mb-2" role="group">
                            <button type="button" class="btn btn-danger" id="btn-pdf-all">
                                <i class="fas fa-file-pdf"></i> Export PDF
                            </button>
                        </div>
                        
                        <div class="btn-group mb-2" role="group">
                            <a href="{{ route('mahasiswa.template') }}" class="btn btn-secondary">
                                <i class="fas fa-download"></i> Download Template
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Data Table Section --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-primary">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-table"></i> Daftar Mahasiswa
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="mahasiswa-table" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="8%" class="text-center">Foto</th>
                            <th width="10%">NIM</th>
                            <th width="15%">Nama</th>
                            <th width="5%" class="text-center">L/P</th>
                            <th width="12%">Email</th>
                            <th width="15%">Prodi</th>
                            <th width="8%" class="text-center">Angkatan</th>
                            <th width="8%" class="text-center">Status</th>
                            <th width="14%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Data will be loaded via AJAX --}}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ========================================== --}}
{{-- MODAL FORM MAHASISWA (ADD/EDIT) --}}
{{-- ========================================== --}}
<div class="modal fade" id="modalMahasiswa" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-user-plus"></i> Tambah Mahasiswa
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formMahasiswa" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="mahasiswa_id" name="mahasiswa_id">
                    <input type="hidden" id="form_method" name="_method" value="POST">
                    
                    {{-- Personal Information --}}
                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-user"></i> Informasi Pribadi
                            </h6>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">NIM <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nim" name="nim" required placeholder="Contoh: 20241001">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama" name="nama" required placeholder="Nama lengkap mahasiswa">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tempat Lahir <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" required placeholder="Kota kelahiran">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" required>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-select form-control" id="jenis_kelamin" name="jenis_kelamin" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">No HP <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="no_hp" name="no_hp" required placeholder="Contoh: 081234567890">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control" id="email" name="email" required placeholder="email@student.ac.id">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Alamat <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3" required placeholder="Alamat lengkap mahasiswa"></textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <hr class="my-4">
                    
                    {{-- Academic Information --}}
                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-graduation-cap"></i> Informasi Akademik
                            </h6>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Program Studi <span class="text-danger">*</span></label>
                                <select class="form-select form-control" id="prodi_id" name="prodi_id" required>
                                    <option value="">Pilih Program Studi</option>
                                    @foreach($prodi as $p)
                                        <option value="{{ $p->id }}">{{ $p->nama_prodi }} ({{ $p->jenjang }}) - {{ $p->fakultas->nama_fakultas }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Angkatan <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="angkatan" name="angkatan" min="2000" max="{{ date('Y') + 1 }}" required value="{{ date('Y') }}">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select class="form-select form-control" id="status" name="status" required>
                                    <option value="aktif">Aktif</option>
                                    <option value="cuti">Cuti</option>
                                    <option value="lulus">Lulus</option>
                                    <option value="dropout">Dropout</option>
                                    <option value="non-aktif">Non-Aktif</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    {{-- Photo Upload --}}
                    <div class="row">
                        <div class="col-12">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-camera"></i> File Pendaftaran Lengkap
                            </h6>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Upload File</label>
                                <input type="file" class="form-control" id="foto" name="foto" accept="image/*">
                                <small class="text-muted">Format: JPG, PNG, JPEG. Maksimal 2MB</small>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div id="preview-foto" class="text-center">
                                {{-- Preview will be shown here --}}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>
                    <button type="submit" class="btn btn-primary" id="btn-save">
                        <i class="fas fa-save"></i> Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ========================================== --}}
{{-- MODAL IMPORT EXCEL --}}
{{-- ========================================== --}}
<div class="modal fade" id="modalImport" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-file-import"></i> Import Data Mahasiswa
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formImport" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Pilih File Excel <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="file-import" name="file" accept=".xlsx,.xls,.csv" required>
                        <small class="text-muted">Format: XLSX, XLS, CSV. Maksimal 5MB</small>
                    </div>
                    
                    <div class="alert alert-info">
                        <h6 class="alert-heading">
                            <i class="fas fa-info-circle"></i> Petunjuk Import
                        </h6>
                        <ol class="mb-0 mt-2">
                            <li>Download template Excel terlebih dahulu</li>
                            <li>Isi data sesuai format yang ada di template</li>
                            <li>Pastikan kode_prodi sesuai dengan database</li>
                            <li>NIM dan Email harus unik (tidak boleh duplikat)</li>
                            <li>Format tanggal: YYYY-MM-DD atau DD-MM-YYYY</li>
                        </ol>
                    </div>
                    
                    <div class="progress d-none" id="import-progress">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 100%">
                            Sedang mengimport data...
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btn-import-submit">
                        <i class="fas fa-upload"></i> Upload & Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ========================================== --}}
{{-- MODAL DETAIL MAHASISWA --}}
{{-- ========================================== --}}
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="fas fa-id-card"></i> Detail Mahasiswa
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detail-content">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2">Memuat data...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times"></i> Tutup
                </button>
                <a href="#" id="btn-pdf-single" class="btn btn-danger" target="_blank">
                    <i class="fas fa-file-pdf"></i> Download PDF
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .border-left-primary {
        border-left: 4px solid #4e73df !important;
    }
    .border-left-success {
        border-left: 4px solid #1cc88a !important;
    }
    .border-left-info {
        border-left: 4px solid #36b9cc !important;
    }
    .border-left-warning {
        border-left: 4px solid #f6c23e !important;
    }
    .text-xs {
        font-size: 0.7rem;
    }
    #preview-foto img {
        max-width: 200px;
        border: 3px solid #e3e6f0;
        border-radius: 10px;
        padding: 5px;
    }
    .table thead th {
        vertical-align: middle;
    }
    .btn-group {
        gap: 2px;
    }
    .d-flex.gap-2 {
        gap: 0.5rem;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    
    // Add CSRF token to all AJAX requests
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    
    // ==========================================
    // INITIALIZE DATATABLE
    // ==========================================
    let table = $('#mahasiswa-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('mahasiswa.data') }}",
            data: function(d) {
                d.prodi_id = $('#filter-prodi').val();
                d.status = $('#filter-status').val();
                d.angkatan = $('#filter-angkatan').val();
                d.jenis_kelamin = $('#filter-gender').val();
            }
        },
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center'},
            {data: 'foto_display', name: 'foto', orderable: false, searchable: false, className: 'text-center'},
            {data: 'nim', name: 'nim'},
            {data: 'nama', name: 'nama'},
            {data: 'jenis_kelamin', name: 'jenis_kelamin', className: 'text-center'},
            {data: 'email', name: 'email'},
            {data: 'prodi_nama', name: 'prodi.nama_prodi'},
            {data: 'angkatan', name: 'angkatan', className: 'text-center'},
            {data: 'status_badge', name: 'status', className: 'text-center'},
            {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center'}
        ],
        order: [[2, 'asc']],
        pageLength: 10,
        language: {
            processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data per halaman",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Menampilkan 0 sampai 0 dari 0 data",
            infoFiltered: "(disaring dari _MAX_ total data)",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            },
            zeroRecords: "Data tidak ditemukan",
            emptyTable: "Tidak ada data yang tersedia"
        },
        drawCallback: function(settings) {
            updateStatistics();
        }
    });
    
    // ==========================================
    // UPDATE STATISTICS
    // ==========================================
    function updateStatistics() {
        $.ajax({
            url: "{{ route('mahasiswa.data') }}",
            data: {
                prodi_id: $('#filter-prodi').val(),
                status: $('#filter-status').val(),
                angkatan: $('#filter-angkatan').val(),
                length: -1
            },
            success: function(data) {
                $('#total-mahasiswa').text(data.recordsTotal || 0);
                
                // Count aktif status
                let aktif = 0;
                if (data.data) {
                    data.data.forEach(item => {
                        if (item.status === 'aktif') aktif++;
                    });
                }
                $('#mahasiswa-aktif').text(aktif);
            },
            error: function(xhr) {
                console.error('Error updating statistics:', xhr);
            }
        });
    }
    
    // ==========================================
    // FILTER FUNCTIONS
    // ==========================================
    $('#btn-filter').click(function() {
        table.ajax.reload();
    });
    
    $('#btn-reset').click(function() {
        $('#filter-prodi').val('');
        $('#filter-status').val('');
        $('#filter-angkatan').val('');
        $('#filter-gender').val('');
        table.ajax.reload();
    });
    
    // ==========================================
    // ADD BUTTON
    // ==========================================
    $('#btn-add').click(function() {
        $('#formMahasiswa')[0].reset();
        $('#mahasiswa_id').val('');
        $('#form_method').val('POST');
        $('#modalTitle').html('<i class="fas fa-user-plus"></i> Tambah Mahasiswa');
        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        $('#preview-foto').html('');
        $('#modalMahasiswa').modal('show');
    });
    
    // ==========================================
    // EDIT BUTTON
    // ==========================================
    // ==========================================
// EDIT BUTTON - SOLUSI SIMPLE
// ==========================================
$(document).on('click', '.btn-edit', function() {
    let id = $(this).data('id');
    
    // Tampilkan modal dengan form kosong
    $('#formMahasiswa')[0].reset();
    $('.form-control').removeClass('is-invalid');
    $('.invalid-feedback').text('');
    $('#preview-foto').html('');
    $('#mahasiswa_id').val('');
    $('#form_method').val('POST');
    $('#modalTitle').html('<i class="fas fa-user-edit"></i> Memuat Data...');
    $('#modalMahasiswa').modal('show');
    
    // Disable semua input sementara
    $('#formMahasiswa input, #formMahasiswa select, #formMahasiswa textarea').prop('disabled', true);
    
    // Tampilkan loading spinner
    $('#btn-save').html('<i class="fas fa-spinner fa-spin"></i> Loading...').prop('disabled', true);
    
    // Ambil data mahasiswa
    $.ajax({
        url: `/mahasiswa/${id}/edit`,
        type: 'GET',
        success: function(response) {
            if (response.success) {
                let data = response.data;
                
                // Enable kembali semua input
                $('#formMahasiswa input, #formMahasiswa select, #formMahasiswa textarea').prop('disabled', false);
                $('#btn-save').html('<i class="fas fa-save"></i> Simpan Data').prop('disabled', false);
                
                // Set judul modal
                $('#modalTitle').html('<i class="fas fa-user-edit"></i> Edit Mahasiswa');
                
                // Isi form dengan data yang sudah ada
                $('#mahasiswa_id').val(data.id);
                $('#form_method').val('PUT');
                $('#nim').val(data.nim);
                $('#nama').val(data.nama);
                $('#tempat_lahir').val(data.tempat_lahir);
                
                // FIX TANGGAL LAHIR: Format untuk input type="date"
                if (data.tanggal_lahir) {
                    // Debug: lihat format asli
                    console.log('Tanggal dari API:', data.tanggal_lahir);
                    
                    // Ekstrak tanggal saja jika ada waktu
                    let dateOnly = data.tanggal_lahir.split(' ')[0];
                    
                    // Pastikan format YYYY-MM-DD
                    if (dateOnly.includes('-')) {
                        // Jika format sudah YYYY-MM-DD
                        $('#tanggal_lahir').val(dateOnly);
                    } else if (dateOnly.includes('/')) {
                        // Convert DD/MM/YYYY to YYYY-MM-DD
                        let parts = dateOnly.split('/');
                        if (parts.length === 3) {
                            let formatted = `${parts[2]}-${parts[1].padStart(2, '0')}-${parts[0].padStart(2, '0')}`;
                            $('#tanggal_lahir').val(formatted);
                        }
                    }
                    
                    // Jika masih kosong, coba parse dengan Date
                    if (!$('#tanggal_lahir').val()) {
                        try {
                            let dateObj = new Date(data.tanggal_lahir);
                            if (!isNaN(dateObj.getTime())) {
                                let year = dateObj.getFullYear();
                                let month = String(dateObj.getMonth() + 1).padStart(2, '0');
                                let day = String(dateObj.getDate()).padStart(2, '0');
                                $('#tanggal_lahir').val(`${year}-${month}-${day}`);
                            }
                        } catch (e) {
                            console.error('Error parsing date:', e);
                        }
                    }
                }
                
                $('#jenis_kelamin').val(data.jenis_kelamin);
                $('#email').val(data.email);
                $('#no_hp').val(data.no_hp);
                $('#angkatan').val(data.angkatan);
                $('#alamat').val(data.alamat);
                $('#prodi_id').val(data.prodi_id);
                $('#status').val(data.status);
                
                // Tampilkan foto jika ada
                if (data.foto) {
                    let fotoUrl = data.foto.startsWith('http') ? data.foto : `/${data.foto}`;
                    $('#preview-foto').html(`
                        <img src="${fotoUrl}" class="img-thumbnail" onerror="this.src='/images/default-avatar.png'">
                        <p class="text-muted mt-2">Foto saat ini</p>
                    `);
                }
            }
        },
        error: function(xhr) {
            $('#modalMahasiswa').modal('hide');
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Gagal memuat data mahasiswa',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });
});
    
    // ==========================================
    // DETAIL BUTTON
    // ==========================================
    $(document).on('click', '.btn-detail', function() {
        let id = $(this).data('id');
        
        $('#detail-content').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="mt-2">Memuat data...</p>
            </div>
        `);
        
        $('#btn-pdf-single').attr('href', `/mahasiswa/${id}/pdf`);
        $('#modalDetail').modal('show');
        
        $.ajax({
            url: `/mahasiswa/${id}`,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    let data = response.data;
                    let jk = data.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
                    let statusBadge = getStatusBadge(data.status);
                    let fotoUrl = data.foto ? `/${data.foto}` : '/images/default-avatar.png';
                    let tglLahir = formatDate(data.tanggal_lahir);
                    
                    let html = `
                        <div class="row">
                            <div class="col-md-4 text-center">
                                <img src="${fotoUrl}" class="img-fluid rounded mb-3" style="max-height: 300px;" onerror="this.src='/images/default-avatar.png'">
                                <h5 class="mb-1">${data.nim}</h5>
                                <p class="text-muted">${data.nama}</p>
                                ${statusBadge}
                            </div>
                            <div class="col-md-8">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-user"></i> Informasi Pribadi
                                </h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Nama Lengkap</th>
                                        <td>: ${data.nama}</td>
                                    </tr>
                                    <tr>
                                        <th>NIM</th>
                                        <td>: ${data.nim}</td>
                                    </tr>
                                    <tr>
                                        <th>Tempat, Tanggal Lahir</th>
                                        <td>: ${data.tempat_lahir}, ${tglLahir}</td>
                                    </tr>
                                    <tr>
                                        <th>Jenis Kelamin</th>
                                        <td>: ${jk}</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>: ${data.email}</td>
                                    </tr>
                                    <tr>
                                        <th>No HP</th>
                                        <td>: ${data.no_hp}</td>
                                    </tr>
                                    <tr>
                                        <th>Alamat</th>
                                        <td>: ${data.alamat}</td>
                                    </tr>
                                </table>
                                
                                <h5 class="text-primary mb-3 mt-4">
                                    <i class="fas fa-graduation-cap"></i> Informasi Akademik
                                </h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Program Studi</th>
                                        <td>: ${data.prodi.nama_prodi} (${data.prodi.jenjang})</td>
                                    </tr>
                                    <tr>
                                        <th>Fakultas</th>
                                        <td>: ${data.prodi.fakultas.nama_fakultas}</td>
                                    </tr>
                                    <tr>
                                        <th>Angkatan</th>
                                        <td>: ${data.angkatan}</td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
                                        <td>: ${statusBadge}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    `;
                    
                    $('#detail-content').html(html);
                }
            },
            error: function() {
                $('#detail-content').html(`
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                        Gagal memuat data mahasiswa
                    </div>
                `);
            }
        });
    });
    
    // Helper function untuk format tanggal
    function formatDate(dateString) {
        if (!dateString) return '-';
        const date = new Date(dateString);
        const options = { year: 'numeric', month: 'long', day: 'numeric' };
        return date.toLocaleDateString('id-ID', options);
    }
    
    // Helper function untuk status badge
    function getStatusBadge(status) {
        const badges = {
            'aktif': 'success',
            'cuti': 'warning',
            'lulus': 'info',
            'dropout': 'danger',
            'non-aktif': 'secondary'
        };
        const color = badges[status] || 'secondary';
        return `<span class="badge bg-${color} fs-6">${status.toUpperCase()}</span>`;
    }
    
    // ==========================================
    // DELETE BUTTON
    // ==========================================
    $(document).on('click', '.btn-delete', function() {
        let id = $(this).data('id');
        let nama = $(this).data('nama');
        
        Swal.fire({
            title: 'Apakah Anda yakin?',
            html: `Data mahasiswa <strong>${nama}</strong> akan dihapus!<br><small class="text-muted">Data yang dihapus tidak dapat dikembalikan.</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
            cancelButtonText: '<i class="fas fa-times"></i> Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/mahasiswa/${id}`,
                    type: 'DELETE',
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Menghapus data...',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                            table.ajax.reload();
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error!', 'Terjadi kesalahan saat menghapus data', 'error');
                    }
                });
            }
        });
    });
    
    // ==========================================
    // SUBMIT FORM (ADD/EDIT)
    // ==========================================
    $('#formMahasiswa').submit(function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        let id = $('#mahasiswa_id').val();
        let method = $('#form_method').val();
        let url = id ? `/mahasiswa/${id}` : "{{ route('mahasiswa.store') }}";
        
        if (method === 'PUT') {
            formData.append('_method', 'PUT');
        }
        
        // Clear previous errors
        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        
        // Disable submit button
        $('#btn-save').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#modalMahasiswa').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    table.ajax.reload();
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        $(`#${key}`).addClass('is-invalid');
                        $(`#${key}`).siblings('.invalid-feedback').text(value[0]);
                    });
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: 'Mohon periksa kembali form Anda'
                    });
                } else {
                    Swal.fire('Error!', 'Terjadi kesalahan saat menyimpan data', 'error');
                }
            },
            complete: function() {
                $('#btn-save').prop('disabled', false).html('<i class="fas fa-save"></i> Simpan Data');
            }
        });
    });
    
    // ==========================================
    // IMPORT EXCEL
    // ==========================================
    $('#btn-import').click(function() {
        $('#formImport')[0].reset();
        $('#import-progress').addClass('d-none');
        $('#modalImport').modal('show');
    });
    
    $('#formImport').submit(function(e) {
        e.preventDefault();
        
        let formData = new FormData(this);
        
        $('#btn-import-submit').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Mengimport...');
        $('#import-progress').removeClass('d-none');
        
        $.ajax({
            url: "{{ route('mahasiswa.import') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.success) {
                    $('#modalImport').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    table.ajax.reload();
                }
            },
            error: function(xhr) {
                let message = xhr.responseJSON?.message || 'Terjadi kesalahan saat import data';
                Swal.fire({
                    icon: 'error',
                    title: 'Import Gagal',
                    html: message
                });
            },
            complete: function() {
                $('#btn-import-submit').prop('disabled', false).html('<i class="fas fa-upload"></i> Upload & Import');
                $('#import-progress').addClass('d-none');
            }
        });
    });
    
    // ==========================================
    // EXPORT EXCEL
    // ==========================================
    $('#btn-export').click(function() {
        let params = new URLSearchParams({
            prodi_id: $('#filter-prodi').val(),
            status: $('#filter-status').val(),
            angkatan: $('#filter-angkatan').val()
        });
        
        Swal.fire({
            icon: 'info',
            title: 'Mengexport data...',
            text: 'Mohon tunggu sebentar',
            timer: 1500,
            showConfirmButton: false
        });
        
        setTimeout(() => {
            window.location.href = "{{ route('mahasiswa.export') }}?" + params.toString();
        }, 1500);
    });
    
    // ==========================================
    // EXPORT PDF ALL
    // ==========================================
    $('#btn-pdf-all').click(function() {
        let params = new URLSearchParams({
            prodi_id: $('#filter-prodi').val(),
            status: $('#filter-status').val(),
            angkatan: $('#filter-angkatan').val()
        });
        
        Swal.fire({
            icon: 'info',
            title: 'Generating PDF...',
            text: 'Mohon tunggu sebentar',
            timer: 1500,
            showConfirmButton: false
        });
        
        setTimeout(() => {
            window.open("{{ route('mahasiswa.pdf.all') }}?" + params.toString(), '_blank');
        }, 1500);
    });
    
    // ==========================================
    // PHOTO PREVIEW
    // ==========================================
    $('#foto').change(function() {
        let file = this.files[0];
        if (file) {
            // Validate file size (2MB)
            if (file.size > 2048000) {
                Swal.fire({
                    icon: 'error',
                    title: 'File Terlalu Besar',
                    text: 'Ukuran file maksimal 2MB'
                });
                $(this).val('');
                $('#preview-foto').html('');
                return;
            }
            
            // Validate file type
            if (!file.type.match('image.*')) {
                Swal.fire({
                    icon: 'error',
                    title: 'File Tidak Valid',
                    text: 'Hanya file gambar yang diperbolehkan'
                });
                $(this).val('');
                $('#preview-foto').html('');
                return;
            }
            
            let reader = new FileReader();
            reader.onload = function(e) {
                $('#preview-foto').html(`
                    <img src="${e.target.result}" class="img-thumbnail">
                    <p class="text-muted mt-2">Preview foto baru</p>
                `);
            }
            reader.readAsDataURL(file);
        }
    });
    
    // ==========================================
    // INITIAL LOAD
    // ==========================================
    updateStatistics();
    
});
</script>
@endpush