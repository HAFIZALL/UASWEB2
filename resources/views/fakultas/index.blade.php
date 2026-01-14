{{-- ============================================ --}}
{{-- resources/views/fakultas/index.blade.php --}}
{{-- FIXED: CRUD Simpan & Edit Berfungsi --}}
{{-- ============================================ --}}
@extends('layouts.app')

@section('title', 'Data Fakultas')
@section('page-title', 'Data Fakultas')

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
                                Total Fakultas</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="total-fakultas">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-building fa-2x text-gray-300"></i>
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
                                Total Program Studi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="total-prodi">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-graduation-cap fa-2x text-gray-300"></i>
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
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Rata-rata Prodi</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800" id="avg-prodi">0</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    {{-- Action Section --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-white">
                <i class="fas fa-tasks"></i> Aksi
            </h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-12">
                    <button type="button" class="btn btn-success" id="btn-add">
                        <i class="fas fa-plus-circle"></i> Tambah Fakultas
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
                <i class="fas fa-table"></i> Daftar Fakultas
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="fakultas-table" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="10%">Kode</th>
                            <th width="25%">Nama Fakultas</th>
                            <th width="20%">Dekan</th>
                            <th width="10%" class="text-center">Total Prodi</th>
                            <th width="10%" class="text-center">Total Mhs</th>
                            <th width="20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ========================================== --}}
{{-- MODAL FORM FAKULTAS (ADD/EDIT) --}}
{{-- ========================================== --}}
<div class="modal fade" id="modalFakultas" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">
                    <i class="fas fa-building"></i> Tambah Fakultas
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formFakultas">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="fakultas_id" name="fakultas_id">
                    <input type="hidden" id="form_method" name="_method" value="POST">
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Kode Fakultas <span class="text-danger">*</span></label>
                                <input type="text" class="form-control text-uppercase" id="kode_fakultas" name="kode_fakultas" required placeholder="Contoh: FT" maxlength="10">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label">Nama Fakultas <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nama_fakultas" name="nama_fakultas" required placeholder="Contoh: Fakultas Teknik">
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Dekan</label>
                        <input type="text" class="form-control" id="dekan" name="dekan" placeholder="Contoh: Dr. Ahmad Fauzi, M.T.">
                        <div class="invalid-feedback"></div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" placeholder="Deskripsi fakultas (optional)"></textarea>
                        <div class="invalid-feedback"></div>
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
{{-- MODAL DETAIL FAKULTAS --}}
{{-- ========================================== --}}
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-info-circle"></i> Detail Fakultas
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
    .text-uppercase {
        text-transform: uppercase;
    }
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
    
    // Initialize DataTable
    let table = $('#fakultas-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('fakultas.data') }}"
        },
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center'},
            {data: 'kode_fakultas', name: 'kode_fakultas'},
            {data: 'nama_fakultas', name: 'nama_fakultas'},
            {data: 'dekan', name: 'dekan', defaultContent: '-'},
            {data: 'total_prodi', name: 'total_prodi', className: 'text-center'},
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
    function updateStatistics() {
        $.ajax({
            url: "{{ route('fakultas.data') }}",
            data: { 
                length: -1,
                draw: 1,
                start: 0
            },
            success: function(data) {
                $('#total-fakultas').text(data.recordsTotal || 0);
                
                let totalProdi = 0;
                let totalMhs = 0;
                
                if (data.data && data.data.length > 0) {
                    data.data.forEach(item => {
                        totalProdi += parseInt(item.total_prodi) || 0;
                        totalMhs += parseInt(item.total_mahasiswa) || 0;
                    });
                }
                
                $('#total-prodi').text(totalProdi);
                $('#total-mahasiswa').text(totalMhs);
                
                let avgProdi = data.recordsTotal > 0 ? (totalProdi / data.recordsTotal).toFixed(1) : 0;
                $('#avg-prodi').text(avgProdi);
            }
        });
    }
    
    // Auto uppercase kode fakultas
    $('#kode_fakultas').on('input', function() {
        this.value = this.value.toUpperCase();
    });
    
    // Add Button
    $('#btn-add').click(function() {
        $('#formFakultas')[0].reset();
        $('#fakultas_id').val('');
        $('#form_method').val('POST');
        $('#modalTitle').html('<i class="fas fa-building"></i> Tambah Fakultas');
        $('.form-control').removeClass('is-invalid');
        $('.invalid-feedback').text('');
        $('#modalFakultas').modal('show');
    });
    
    // Refresh Button
    $('#btn-refresh').click(function() {
        table.ajax.reload();
        updateStatistics();
        Swal.fire({
            icon: 'success',
            title: 'Data Direfresh!',
            timer: 1000,
            showConfirmButton: false
        });
    });
    
    // Edit Button
    $(document).on('click', '.btn-edit', function() {
        let id = $(this).data('id');
        
        $.ajax({
            url: `/fakultas/${id}/edit`,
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
                    
                    $('#fakultas_id').val(data.id);
                    $('#form_method').val('PUT');
                    $('#kode_fakultas').val(data.kode_fakultas);
                    $('#nama_fakultas').val(data.nama_fakultas);
                    $('#dekan').val(data.dekan);
                    $('#deskripsi').val(data.deskripsi);
                    
                    $('#modalTitle').html('<i class="fas fa-edit"></i> Edit Fakultas');
                    $('.form-control').removeClass('is-invalid');
                    $('#modalFakultas').modal('show');
                }
            },
            error: function() {
                Swal.fire('Error!', 'Gagal memuat data fakultas', 'error');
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
            url: `/fakultas/${id}`,
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    let data = response.data;
                    let totalProdi = data.prodi_count || 0;
                    let totalMhs = data.mahasiswa_count || 0;
                    
                    let html = `
                        <div class="row">
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-building"></i> Informasi Fakultas
                                </h5>
                                <table class="table table-borderless">
                                    <tr>
                                        <th width="40%">Kode Fakultas</th>
                                        <td>: <strong>${data.kode_fakultas}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Nama Fakultas</th>
                                        <td>: <strong>${data.nama_fakultas}</strong></td>
                                    </tr>
                                    <tr>
                                        <th>Dekan</th>
                                        <td>: ${data.dekan || '-'}</td>
                                    </tr>
                                    <tr>
                                        <th>Total Program Studi</th>
                                        <td>: <span class="badge bg-success">${totalProdi} Prodi</span></td>
                                    </tr>
                                    <tr>
                                        <th>Total Mahasiswa</th>
                                        <td>: <span class="badge bg-info">${totalMhs} Mahasiswa</span></td>
                                    </tr>
                                    <tr>
                                        <th>Deskripsi</th>
                                        <td>: ${data.deskripsi || '-'}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-graduation-cap"></i> Daftar Program Studi
                                </h5>
                    `;
                    
                    if (data.prodi && data.prodi.length > 0) {
                        html += '<div class="list-group" style="max-height: 400px; overflow-y: auto;">';
                        data.prodi.forEach(prodi => {
                            html += `
                                <div class="list-group-item list-group-item-action">
                                    <div class="d-flex w-100 justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">${prodi.nama_prodi}</h6>
                                            <small class="text-muted">Kode: ${prodi.kode_prodi}</small>
                                        </div>
                                        <span class="badge bg-primary">${prodi.jenjang}</span>
                                    </div>
                                    ${prodi.kaprodi ? `<small><i class="fas fa-user"></i> ${prodi.kaprodi}</small>` : ''}
                                </div>
                            `;
                        });
                        html += '</div>';
                    } else {
                        html += `
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                Belum ada program studi terdaftar
                            </div>
                        `;
                    }
                    
                    html += `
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
                        Gagal memuat data fakultas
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
            html: `Fakultas <strong>${nama}</strong> akan dihapus!<br><small class="text-muted">Data yang dihapus tidak dapat dikembalikan.</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: '<i class="fas fa-trash"></i> Ya, Hapus!',
            cancelButtonText: '<i class="fas fa-times"></i> Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/fakultas/${id}`,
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
                            updateStatistics();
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
    $('#formFakultas').submit(function(e) {
        e.preventDefault();
        
        let id = $('#fakultas_id').val();
        let method = $('#form_method').val();
        let url = id ? `/fakultas/${id}` : "{{ route('fakultas.store') }}";
        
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
        $('.form-control').removeClass('is-invalid');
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
                    $('#modalFakultas').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    });
                    table.ajax.reload();
                    updateStatistics();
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
    updateStatistics();
});
</script>
@endpush