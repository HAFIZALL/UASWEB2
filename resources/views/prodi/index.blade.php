{{-- ============================================ --}}
{{-- resources/views/prodi/index.blade.php --}}
{{-- FIXED: CRUD Simpan & Edit Berfungsi --}}
{{-- ============================================ --}}
@extends('layouts.app')

@section('title', 'Data Program Studi')
@section('page-title', 'Data Program Studi')

@section('content')
<div class="container-fluid">
    
    {{-- Statistics Cards --}}
    <div class="row mb-4">
        <div class="col-xl-2 col-md-4 mb-3">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Prodi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="total-prodi">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-graduation-cap fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">D3/D4</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="total-d3">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-layer-group fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 mb-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">S1</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="total-s1">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-graduate fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">S2</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="total-s2">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-tie fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 mb-3">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">S3</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="total-s3">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-book-reader fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-2 col-md-4 mb-3">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Total Mhs</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="total-mahasiswa">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Filter & Action Section --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-filter"></i> Filter & Aksi
            </h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label class="form-label fw-bold">
                        <i class="fas fa-building"></i> Filter Fakultas
                    </label>
                    <select class="form-select" id="filter-fakultas">
                        <option value="">Semua Fakultas</option>
                        @foreach($fakultas as $f)
                            <option value="{{ $f->id }}">{{ $f->nama_fakultas }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label fw-bold">
                        <i class="fas fa-layer-group"></i> Filter Jenjang
                    </label>
                    <select class="form-select" id="filter-jenjang">
                        <option value="">Semua Jenjang</option>
                        <option value="D3">D3</option>
                        <option value="D4">D4</option>
                        <option value="S1">S1</option>
                        <option value="S2">S2</option>
                        <option value="S3">S3</option>
                    </select>
                </div>
                
                <div class="col-md-5">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-primary" id="btn-filter">
                            <i class="fas fa-search"></i> Filter
                        </button>
                        <button type="button" class="btn btn-secondary" id="btn-reset">
                            <i class="fas fa-redo"></i> Reset
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-12">
                    <button type="button" class="btn btn-success" id="btn-add">
                        <i class="fas fa-plus-circle"></i> Tambah Program Studi
                    </button>
                    <button type="button" class="btn btn-info text-white" id="btn-refresh">
                        <i class="fas fa-sync-alt"></i> Refresh Data
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Data Table Section --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-table"></i> Daftar Program Studi
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="prodi-table" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th width="4%" class="text-center">No</th>
                            <th width="8%">Kode</th>
                            <th width="5%" class="text-center">Jenjang</th>
                            <th width="20%">Nama Program Studi</th>
                            <th width="18%">Fakultas</th>
                            <th width="15%">Kaprodi</th>
                            <th width="8%" class="text-center">Kuota</th>
                            <th width="8%" class="text-center">Total Mhs</th>
                            <th width="14%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ========================================== --}}
{{-- MODAL FORM PRODI (ADD/EDIT) --}}
{{-- ========================================== --}}
<div class="modal fade" id="modalProdi" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-graduation-cap"></i> Tambah Program Studi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formProdi">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="prodi_id" name="prodi_id">
                    <input type="hidden" id="form_method" name="_method" value="POST">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Fakultas <span class="text-danger">*</span></label>
                                <select class="form-select select2" id="fakultas_id" name="fakultas_id" required>
                                    <option value="">Pilih Fakultas</option>
                                    @foreach($fakultas as $f)
                                        <option value="{{ $f->id }}">{{ $f->nama_fakultas }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Kode Prodi <span class="text-danger">*</span></label>
                                <input type="text" class="form-control text-uppercase" id="kode_prodi" name="kode_prodi" required placeholder="TI" maxlength="10">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label class="form-label">Jenjang <span class="text-danger">*</span></label>
                                <select class="form-select" id="jenjang" name="jenjang" required>
                                    <option value="">Pilih</option>
                                    <option value="D3">D3</option>
                                    <option value="D4">D4</option>
                                    <option value="S1">S1</option>
                                    <option value="S2">S2</option>
                                    <option value="S3">S3</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Program Studi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="nama_prodi" name="nama_prodi" required placeholder="Contoh: Teknik Informatika">
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Ketua Program Studi (Kaprodi)</label>
                                <input type="text" class="form-control" id="kaprodi" name="kaprodi" placeholder="Contoh: Dr. Ahmad Fauzi, M.Kom.">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Kuota <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="kuota" name="kuota" required min="0" value="100">
                                <div class="invalid-feedback"></div>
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
{{-- MODAL DETAIL PRODI --}}
{{-- ========================================== --}}
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-info-circle"></i> Detail Program Studi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .border-left-primary { border-left: 4px solid #4e73df !important; }
    .border-left-success { border-left: 4px solid #1cc88a !important; }
    .border-left-info { border-left: 4px solid #36b9cc !important; }
    .border-left-warning { border-left: 4px solid #f6c23e !important; }
    .border-left-danger { border-left: 4px solid #e74a3b !important; }
    .border-left-secondary { border-left: 4px solid #858796 !important; }
    .text-xs { font-size: 0.7rem; }
    .text-uppercase { text-transform: uppercase; }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    
    // ==========================================
    // SETUP AJAX CSRF TOKEN - PENTING!
    // ==========================================
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });
    
    // Initialize Select2
    $('.select2').select2({
        theme: 'bootstrap-5',
        dropdownParent: $('#modalProdi'),
        width: '100%'
    });
    
    // Auto uppercase kode prodi
    $('#kode_prodi').on('input', function() {
        this.value = this.value.toUpperCase();
    });
    
    // Initialize DataTable
    let table = $('#prodi-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('prodi.data') }}",
            data: function(d) {
                d.fakultas_id = $('#filter-fakultas').val();
                d.jenjang = $('#filter-jenjang').val();
            }
        },
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center'},
            {data: 'kode_prodi', name: 'kode_prodi'},
            {data: 'jenjang', name: 'jenjang', className: 'text-center'},
            {data: 'nama_prodi', name: 'nama_prodi'},
            {data: 'fakultas_nama', name: 'fakultas.nama_fakultas'},
            {data: 'kaprodi', name: 'kaprodi'},
            {data: 'kuota_badge', name: 'kuota', className: 'text-center'},
            {data: 'total_mahasiswa', name: 'total_mahasiswa', className: 'text-center'},
            {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center'}
        ],
        order: [[1, 'asc']],
        language: {
            processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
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
            emptyTable: "Tidak ada data"
        }
    });
    
    // Update Statistics
    function updateStatisticsAccurate() {
        $.ajax({
            url: "{{ route('prodi.data') }}",
            data: { 
                length: -1,
                fakultas_id: $('#filter-fakultas').val(),
                jenjang: $('#filter-jenjang').val()
            },
            success: function(data) {
                $('#total-prodi').text(data.recordsTotal || 0);
                
                let d3=0, d4=0, s1=0, s2=0, s3=0, totalMhs=0;
                
                if (data.data && data.data.length > 0) {
                    data.data.forEach(item => {
                        if(item.jenjang === 'D3') d3++;
                        if(item.jenjang === 'D4') d4++;
                        if(item.jenjang === 'S1') s1++;
                        if(item.jenjang === 'S2') s2++;
                        if(item.jenjang === 'S3') s3++;
                        
                        let mhsCount = parseInt(item.total_mahasiswa) || 0;
                        totalMhs += mhsCount;
                    });
                }
                
                $('#total-d3').text(d3 + d4);
                $('#total-s1').text(s1);
                $('#total-s2').text(s2);
                $('#total-s3').text(s3);
                $('#total-mahasiswa').text(totalMhs);
            }
        });
    }
    
    // Filter
    $('#btn-filter').click(function() {
        table.ajax.reload();
        setTimeout(() => updateStatisticsAccurate(), 500);
    });
    
    $('#btn-reset').click(function() {
        $('#filter-fakultas, #filter-jenjang').val('');
        table.ajax.reload();
        setTimeout(() => updateStatisticsAccurate(), 500);
    });
    
    $('#btn-refresh').click(function() {
        table.ajax.reload();
        updateStatisticsAccurate();
        Swal.fire({
            icon: 'success',
            title: 'Data Direfresh!',
            timer: 1000,
            showConfirmButton: false
        });
    });
    
    // Add Button
    $('#btn-add').click(function() {
        $('#formProdi')[0].reset();
        $('#prodi_id').val('');
        $('#form_method').val('POST');
        $('#modalTitle').html('<i class="fas fa-graduation-cap"></i> Tambah Program Studi');
        $('.form-control, .form-select').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        $('.select2').val(null).trigger('change');
        $('#modalProdi').modal('show');
    });
    
    // Edit Button
    $(document).on('click', '.btn-edit', function() {
        let id = $(this).data('id');
        
        $.ajax({
            url: `/prodi/${id}/edit`,
            type: 'GET',
            beforeSend: function() {
                Swal.fire({
                    title: 'Loading...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });
            },
            success: function(response) {
                Swal.close();
                
                if (response.success) {
                    let data = response.data;
                    
                    $('#prodi_id').val(data.id);
                    $('#form_method').val('PUT');
                    $('#fakultas_id').val(data.fakultas_id).trigger('change');
                    $('#kode_prodi').val(data.kode_prodi);
                    $('#nama_prodi').val(data.nama_prodi);
                    $('#jenjang').val(data.jenjang);
                    $('#kaprodi').val(data.kaprodi);
                    $('#kuota').val(data.kuota);
                    
                    $('#modalTitle').html('<i class="fas fa-edit"></i> Edit Program Studi');
                    $('.form-control, .form-select').removeClass('is-invalid');
                    $('#modalProdi').modal('show');
                }
            },
            error: function() {
                Swal.fire('Error!', 'Gagal memuat data prodi', 'error');
            }
        });
    });
    
    // Detail Button
    $(document).on('click', '.btn-detail', function() {
        let id = $(this).data('id');
        
        $('#detail-content').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-primary"></div>
                <p class="mt-2">Memuat data...</p>
            </div>
        `);
        
        $('#modalDetail').modal('show');
        
        $.ajax({
            url: `/prodi/${id}`,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    let data = response.data;
                    let totalMhs = data.mahasiswa_count || 0;
                    let persentase = data.kuota > 0 ? ((totalMhs / data.kuota) * 100).toFixed(1) : 0;
                    let progressColor = persentase >= 90 ? 'danger' : persentase >= 70 ? 'warning' : 'success';
                    
                    let html = `
                        <div class="row">
                            <div class="col-md-12">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-graduation-cap"></i> Informasi Program Studi
                                </h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="35%">Kode Prodi</th>
                                        <td>: <strong>${data.kode_prodi}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Nama Program Studi</th>
                                        <td>: <strong>${data.jenjang} ${data.nama_prodi}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Fakultas</th>
                                        <td>: ${data.fakultas.nama_fakultas}</td>
                                    </tr>
                                    <tr>
                                        <th>Jenjang</th>
                                        <td>: <span class="badge bg-primary">${data.jenjang}</span></td>
                                    </tr>
                                    <tr>
                                        <th>Ketua Program Studi</th>
                                        <td>: ${data.kaprodi || '-'}</td>
                                    </tr>
                                    <tr>
                                        <th>Kuota Mahasiswa</th>
                                        <td>: <strong>${data.kuota}</strong> Mahasiswa</td>
                                    </tr>
                                    <tr>
                                        <th>Total Mahasiswa Saat Ini</th>
                                        <td>: <strong>${totalMhs}</strong> Mahasiswa (${persentase}%)</td>
                                    </tr>
                                    <tr>
                                        <th>Sisa Kuota</th>
                                        <td>: <strong>${data.kuota - totalMhs}</strong> Mahasiswa</td>
                                    </tr>
                                </table>
                                
                                <div class="mt-4">
                                    <label class="form-label fw-bold">
                                        <i class="fas fa-chart-line"></i> Tingkat Pengisian Kuota:
                                    </label>
                                    <div class="progress" style="height: 30px;">
                                        <div class="progress-bar bg-${progressColor}" 
                                             role="progressbar" 
                                             style="width: ${persentase}%" 
                                             aria-valuenow="${persentase}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                            <strong>${totalMhs} / ${data.kuota} (${persentase}%)</strong>
                                        </div>
                                    </div>
                                    <small class="text-muted mt-2 d-block">
                                        ${persentase >= 90 ? '<i class="fas fa-exclamation-triangle text-danger"></i> Kuota hampir penuh!' : 
                                          persentase >= 70 ? '<i class="fas fa-info-circle text-warning"></i> Kuota sudah terisi lebih dari 70%' : 
                                          '<i class="fas fa-check-circle text-success"></i> Kuota masih tersedia'}
                                    </small>
                                </div>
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
                        Gagal memuat data prodi
                    </div>
                `);
            }
        });
    });
    
    // Delete Button
    $(document).on('click', '.btn-delete', function() {
        let id = $(this).data('id');
        let nama = $(this).data('nama');
        
        Swal.fire({
            title: 'Apakah Anda yakin?',
            html: `Program Studi <strong>${nama}</strong> akan dihapus!<br><small class="text-muted">Data yang dihapus tidak dapat dikembalikan.</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
            cancelButtonText: '<i class="fas fa-times"></i> Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/prodi/${id}`,
                    type: 'DELETE',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    beforeSend: function() {
                        Swal.fire({
                            title: 'Menghapus data...',
                            allowOutsideClick: false,
                            didOpen: () => { Swal.showLoading(); }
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
                            updateStatisticsAccurate();
                        }
                    },
                    error: function(xhr) {
                        let message = xhr.responseJSON?.message || 'Terjadi kesalahan saat menghapus data';
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Menghapus!',
                            html: message,
                            confirmButtonText: 'OK'
                        });
                    }
                });
            }
        });
    });
    
    // ==========================================
    // SUBMIT FORM - FIXED VERSION
    // ==========================================
    $('#formProdi').submit(function(e) {
        e.preventDefault();
        
        let id = $('#prodi_id').val();
        let method = $('#form_method').val();
        let url = id ? `/prodi/${id}` : "{{ route('prodi.store') }}";
        
        // Ambil data form
        let formData = new FormData(this);
        
        // PENTING: Untuk PUT method, Laravel perlu _method
        if (method === 'PUT') {
            formData.append('_method', 'PUT');
        }
        
        console.log('Submitting to:', url);
        console.log('Method:', method);
        console.log('ID:', id);
        
        // Reset validation
        $('.form-control, .form-select').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        
        $('#btn-save').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Menyimpan...');
        
        $.ajax({
            url: url,
            type: 'POST', // PENTING: Selalu gunakan POST, Laravel akan handle _method
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log('Success response:', response);
                
                if (response.success) {
                    $('#modalProdi').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    table.ajax.reload();
                    updateStatisticsAccurate();
                }
            },
            error: function(xhr) {
                console.error('Error response:', xhr);
                
                if (xhr.status === 422) {
                    // Validation errors
                    let errors = xhr.responseJSON.errors;
                    $.each(errors, function(key, value) {
                        $(`#${key}`).addClass('is-invalid');
                        $(`#${key}`).siblings('.invalid-feedback').text(value[0]);
                    });
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: 'Mohon periksa kembali form Anda',
                        confirmButtonText: 'OK'
                    });
                } else if (xhr.status === 419) {
                    // CSRF Token expired
                    Swal.fire({
                        icon: 'error',
                        title: 'Session Expired',
                        text: 'Halaman akan di-refresh. Silakan coba lagi.',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        location.reload();
                    });
                } else {
                    // Other errors
                    let message = xhr.responseJSON?.message || 'Terjadi kesalahan saat menyimpan data';
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: message,
                        confirmButtonText: 'OK'
                    });
                }
            },
            complete: function() {
                $('#btn-save').prop('disabled', false).html('<i class="fas fa-save"></i> Simpan Data');
            }
        });
    });
    
    // Initial Load
    updateStatisticsAccurate();
});
</script>
@endpush