@extends('layouts.app', ['title' => 'Permohonan Informasi'])

@section('content')
@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css">

<style>
    #table-permohonan tbody tr:hover { background-color: #f2f7fb; }

    .action-buttons { display: flex; gap: 5px; justify-content: center; }
    .action-buttons .btn {
        width: 40px; height: 40px; font-size: 16px;
        display: flex; align-items: center; justify-content: center;
        padding: 0; border-radius: 6px; color: white;
        transition: transform 0.2s;
    }
    .action-buttons .btn-warning { background-color: #FFA500; border: none; }
    .action-buttons .btn-danger { background-color: #FF4D4F; border: none; }
    .action-buttons .btn-info { background-color: #17a2b8; border: none; }
    .action-buttons .btn:hover { transform: scale(1.1); }

    .pagination { justify-content: flex-end !important; }

    .control-bar { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 15px; flex-wrap: wrap; gap: 15px; }
    .left-controls { display: flex; flex-direction: column; align-items: flex-start; gap: 10px; }
    .right-controls { display: flex; align-items: center; }
    .entries-control { display: flex; align-items: center; gap: 10px; }

    .search-container { position: relative; width: 300px; }
    .search-container .form-control { padding-right: 40px; }
    .clear-search {
        position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
        background: none; border: none; color: #999; cursor: pointer; display: none;
    }
    .clear-search:hover { color: #333; }

    .btn-download-excel { 
        background: #28a745; color: #fff; border: none; border-radius: 8px; padding: 8px 14px; 
        display: flex; align-items: center; gap: 6px; font-size: 14px; font-weight: 500; cursor: pointer; 
        transition: .3s; font-family: 'Poppins', sans-serif; text-decoration: none;
    }
    .btn-download-excel:hover { background: #218838; color: #fff; text-decoration: none; }

    .status-select {
        min-width: 130px;
        border-radius: 6px;
        font-size: 14px;
        padding: 6px 10px;
    }

    td.permohonan-col {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    td.permohonan-col:hover {
        white-space: normal;
        overflow: visible;
        position: relative;
        z-index: 1;
        background: white;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .badge-light {
        background-color: #f8f9fa;
        color: #6c757d;
        font-weight: 500;
    }

    /* Modal styles */
    .modal-dialog {
        max-width: 90%;
        margin: 1.75rem auto;
    }

    .modal-content {
        border-radius: 10px;
        border: none;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    .modal-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
        padding: 1rem 1.5rem;
    }

    .modal-body {
        padding: 1.5rem;
        max-height: 70vh;
        overflow-y: auto;
    }

    .modal-body img {
        max-width: 100%;
        height: auto;
        display: block;
        margin: 0 auto;
    }

    .modal-body iframe {
        width: 100%;
        height: 500px;
        border: none;
    }

    .modal-body .file-info {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 15px;
    }

    .btn-view-file {
        display: flex;
        align-items: center;
        gap: 6px;
        background-color: #17a2b8;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 6px 12px;
        font-size: 14px;
        transition: all 0.3s;
        text-decoration: none;
    }

    .btn-view-file:hover {
        background-color: #138496;
        color: white;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    @media (max-width: 768px) {
        .control-bar {
            flex-direction: column;
            align-items: stretch;
        }
        
        .left-controls {
            width: 100%;
        }
        
        .right-controls {
            width: 100%;
            justify-content: space-between;
        }
        
        .search-container {
            width: 100%;
        }
        
        .entries-control {
            flex-wrap: wrap;
        }
        
        td.permohonan-col {
            max-width: 150px;
        }
        
        .modal-dialog {
            max-width: 95%;
            margin: 0.5rem auto;
        }
        
        .modal-body iframe {
            height: 300px;
        }
    }
</style>
@endpush

<div class="main-content">
    <section class="section">
        <div class="section-header"><h1>Daftar Permohonan Informasi</h1></div>
        <div class="section-body">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <div class="control-bar">
                        <div class="left-controls">
                            <button class="btn-download-excel" onclick="downloadExcel()">
                                <i class="fas fa-file-excel"></i> Download Excel
                            </button>
                            <div class="entries-control">
                                <label for="entries-select" class="mb-0">Tampilkan</label>
                                <select id="entries-select" class="form-control form-control-sm" style="width: auto;">
                                    <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                                    <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                                </select>
                                <span>entri</span>
                            </div>
                        </div>
                        <div class="right-controls">
                            <div class="search-container">
                                <input type="text" class="form-control" id="custom-search" placeholder="Cari data..." value="{{ request('search') }}">
                                <button class="clear-search" id="clear-search" type="button">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="table-permohonan">
                            <thead class="thead-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Telepon</th>
                                    <th>Instansi</th>
                                    <th>Email</th>
                                    <th class="permohonan-col">Isi Permohonan</th>
                                    <th>Lampiran</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($permohonans as $index => $permohonan)
                                <tr>
                                    <td>{{ $permohonans->firstItem() + $index }}</td>
                                    <td>{{ $permohonan->nama }}</td>
                                    <td>{{ $permohonan->nomor_telepon }}</td>
                                    <td>{{ $permohonan->asal_instansi ?? '-' }}</td>
                                    <td>{{ $permohonan->alamat_email }}</td>
                                    <td class="text-left permohonan-col" title="{{ $permohonan->permohonan }}">
                                        {{ Str::limit($permohonan->permohonan, 80) }}
                                    </td>
                                    <td>
                                        @if($permohonan->file_path)
                                            <button type="button" 
                                                    class="btn-view-file" 
                                                    data-toggle="modal" 
                                                    data-target="#fileModal"
                                                    data-file-url="{{ asset('storage/' . $permohonan->file_path) }}"
                                                    data-file-name="{{ basename($permohonan->file_path) }}">
                                                <i class="fas fa-eye"></i> Lihat
                                            </button>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('permohonan.updateStatus', $permohonan->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <select name="status" 
                                                    class="form-control form-control-sm status-select"
                                                    onchange="this.form.submit()">
                                                <option value="diproses" {{ $permohonan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                                <option value="selesai" {{ $permohonan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                <option value="ditolak" {{ $permohonan->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td class="action-buttons">
                                        <a href="{{ route('permohonan.edit', $permohonan->id) }}" 
                                           class="btn btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('permohonan.destroy', $permohonan->id) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div>
                            Menampilkan {{ $permohonans->firstItem() ?? 0 }} hingga {{ $permohonans->lastItem() ?? 0 }} dari {{ $permohonans->total() }} entri
                        </div>
                        <div>{{ $permohonans->links('pagination::bootstrap-4') }}</div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="fileModal" tabindex="-1" role="dialog" aria-labelledby="fileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="fileModalLabel">Lampiran Permohonan</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div id="file-info" class="file-info mb-3">
                    <p><strong>Nama File:</strong> <span id="file-name"></span></p>
                </div>
                <div id="file-preview"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <a href="#" id="download-file" class="btn btn-primary" download>
                    <i class="fas fa-download"></i> Download
                </a>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

<script>
function downloadExcel() {
    const btn = document.querySelector('.btn-download-excel');
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Membuat Excel...';
    btn.disabled = true;

    try {
        const table = document.querySelector('#table-permohonan').cloneNode(true);
        
        table.querySelectorAll('tr').forEach(row => {
            const cells = row.querySelectorAll('td, th');
            if (cells.length > 0) row.removeChild(cells[cells.length - 1]);
        });

        const wb = XLSX.utils.table_to_book(table);
        XLSX.writeFile(wb, `Data_Permohonan_Informasi_${new Date().toISOString().split('T')[0]}.xlsx`);

    } catch(e) {
        console.error(e);
        alert('Terjadi kesalahan saat membuat Excel.');
    } finally {
        btn.innerHTML = originalText;
        btn.disabled = false;
    }
}

document.addEventListener('DOMContentLoaded', function(){
    const searchInput = document.getElementById('custom-search');
    const clearSearch = document.getElementById('clear-search');
    const entriesSelect = document.getElementById('entries-select');

    // Entries select handler
    if(entriesSelect){
        entriesSelect.addEventListener('change', function(){
            const perPage = this.value;
            const url = new URL(window.location.href);
            url.searchParams.set('per_page', perPage);
            window.location.href = url.toString();
        });
    }

    // Search functionality
    if(searchInput && clearSearch){
        searchInput.addEventListener('input', () => { 
            clearSearch.style.display = searchInput.value ? 'block' : 'none'; 
        });
        
        clearSearch.addEventListener('click', () => {
            searchInput.value = ''; 
            clearSearch.style.display = 'none';
            const url = new URL(window.location.href);
            url.searchParams.delete('search');
            window.location.href = url.toString();
        });
        
        searchInput.addEventListener('keypress', function(e){
            if(e.key === 'Enter'){
                const searchTerm = this.value;
                const url = new URL(window.location.href);
                if(searchTerm) {
                    url.searchParams.set('search', searchTerm);
                } else {
                    url.searchParams.delete('search');
                }
                window.location.href = url.toString();
            }
        });
        
        clearSearch.style.display = searchInput.value ? 'block' : 'none';
    }

    $('#fileModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const fileUrl = button.data('file-url');
        const fileName = button.data('file-name');
        const fileExt = fileName.split('.').pop().toLowerCase();
        
        $('#file-name').text(fileName);
        $('#download-file').attr('href', fileUrl).attr('download', fileName);
        
        $('#file-preview').empty();
        
        if (['jpg', 'jpeg', 'png', 'gif', 'bmp'].includes(fileExt)) {
            $('#file-preview').html(`<img src="${fileUrl}" class="img-fluid" alt="${fileName}">`);
        } else if (['pdf'].includes(fileExt)) {
            $('#file-preview').html(`<iframe src="${fileUrl}" frameborder="0"></iframe>`);
        } else if (['txt', 'csv'].includes(fileExt)) {
            $.get(fileUrl, function(data) {
                $('#file-preview').html(`<pre class="bg-light p-3 rounded">${data}</pre>`);
            }).fail(function() {
                $('#file-preview').html('<div class="alert alert-info">File tidak dapat ditampilkan. Silakan download untuk melihat isinya.</div>');
            });
        } else if (['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'].includes(fileExt)) {
            $('#file-preview').html('<div class="alert alert-info">File dokumen tidak dapat ditampilkan langsung. Silakan download untuk membuka file.</div>');
        } else {
            $('#file-preview').html('<div class="alert alert-warning">Format file tidak didukung untuk preview. Silakan download untuk membuka file.</div>');
        }
    });
    
    $('#fileModal').on('hidden.bs.modal', function () {
        $('#file-preview').empty();
        $('#file-name').text('');
    });
});
</script>
@endpush