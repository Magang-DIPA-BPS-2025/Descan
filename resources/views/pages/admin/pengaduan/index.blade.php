@extends('layouts.app', ['title' => 'Data Pengaduan'])

@section('content')
@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css">

<style>
    #table-pengaduan tbody tr:hover { background-color: #f2f7fb; }

    .action-buttons { display: flex; gap: 5px; justify-content: center; }
    .action-buttons .btn {
        width: 40px; height: 40px; font-size: 16px;
        display: flex; align-items: center; justify-content: center;
        padding: 0; border-radius: 6px; color: white;
        transition: transform 0.2s;
    }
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

    table td, table th {
        white-space: normal !important;
        word-wrap: break-word;
        vertical-align: middle;
    }

    td.deskripsi-col, td.alamat-col {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    td.judul-col {
        max-width: 150px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    td.deskripsi-col:hover,
    td.alamat-col:hover,
    td.judul-col:hover {
        white-space: normal;
        overflow: visible;
        position: relative;
        z-index: 100;
        background-color: white;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .status-select {
        min-width: 120px;
        font-size: 14px;
    }
</style>
@endpush

<div class="main-content">
    <section class="section">
        <div class="section-header">
            <h1>Data Pengaduan</h1>
        </div>
        
        <div class="section-body">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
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
                                    <option value="10" {{ request('perPage') == 10 ? 'selected' : '' }}>10</option>
                                    <option value="25" {{ request('perPage') == 25 ? 'selected' : '' }}>25</option>
                                    <option value="50" {{ request('perPage') == 50 ? 'selected' : '' }}>50</option>
                                    <option value="100" {{ request('perPage') == 100 ? 'selected' : '' }}>100</option>
                                </select>
                                <span>entri</span>
                            </div>
                        </div>
                        <div class="right-controls">
                            <div class="search-container">
                                <input type="text" class="form-control" id="custom-search" placeholder="Cari data...">
                                <button class="clear-search" id="clear-search" type="button">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="table-pengaduan">
                            <thead class="thead-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Telepon</th>
                                    <th>Alamat</th>
                                    <th>Judul</th>
                                    <th>Deskripsi</th>
                                    <th>Lampiran</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($datas as $index => $pengaduan)
                                    <tr>
                                        <td>{{ $datas->firstItem() + $index }}</td>
                                        <td>{{ $pengaduan->nama }}</td>
                                        <td>{{ $pengaduan->email }}</td>
                                        <td>{{ $pengaduan->telepon }}</td>
                                        <td class="alamat-col" title="{{ $pengaduan->alamat }}">{{ $pengaduan->alamat }}</td>
                                        <td class="judul-col" title="{{ $pengaduan->judul }}">{{ $pengaduan->judul }}</td>
                                        <td class="deskripsi-col" title="{{ $pengaduan->deskripsi }}">{{ $pengaduan->deskripsi }}</td>
                                        <td>
                                            @if($pengaduan->file)
                                                <a href="{{ asset('storage/' . $pengaduan->file) }}" target="_blank" class="btn btn-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('pengaduan.updateStatus', $pengaduan->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" class="form-control form-control-sm status-select" onchange="this.form.submit()">
                                                    <option value="baru" {{ $pengaduan->status == 'baru' ? 'selected' : '' }}>Baru</option>
                                                    <option value="diproses" {{ $pengaduan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                                    <option value="selesai" {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                    <option value="ditolak" {{ $pengaduan->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($pengaduan->created_at)->format('d-m-Y H:i') }}</td>
                                        <td class="action-buttons">
                                            <form action="{{ route('pengaduan.destroy', $pengaduan->id) }}" method="POST"
                                                  onsubmit="return confirm('Yakin ingin hapus pengaduan ini?')">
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
                            Menampilkan {{ $datas->firstItem() ?? 0 }} hingga {{ $datas->lastItem() ?? 0 }} dari {{ $datas->total() }} entri
                        </div>
                        <div>{{ $datas->links('pagination::bootstrap-4') }}</div>
                    </div>

                </div>
            </div>
        </div>
    </section>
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
            // Clone the table without the action column
            const table = document.getElementById('table-pengaduan').cloneNode(true);
            
            // Remove the last column (aksi)
            table.querySelectorAll('tr').forEach(row => {
                const cells = row.querySelectorAll('td, th');
                if (cells.length > 0) row.removeChild(cells[cells.length - 1]);
            });

            // Remove form elements from status column
            const statusCells = table.querySelectorAll('td:nth-child(9)');
            statusCells.forEach(cell => {
                const select = cell.querySelector('select');
                if (select) {
                    cell.innerHTML = select.options[select.selectedIndex].text;
                }
            });

            // Convert to Excel
            const wb = XLSX.utils.table_to_book(table);
            XLSX.writeFile(wb, `Data_Pengaduan_${new Date().toISOString().split('T')[0]}.xlsx`);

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

        if(entriesSelect){
            entriesSelect.addEventListener('change', function(){
                const perPage = this.value;
                const url = new URL(window.location.href);
                url.searchParams.set('perPage', perPage);
                window.location.href = url.toString();
            });
        }

        if(searchInput && clearSearch){
            searchInput.addEventListener('input',()=>{ 
                clearSearch.style.display = searchInput.value ? 'block':'none'; 
            });
            
            clearSearch.addEventListener('click', ()=>{
                searchInput.value=''; 
                clearSearch.style.display='none';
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
        }
    });
</script>
@endpush