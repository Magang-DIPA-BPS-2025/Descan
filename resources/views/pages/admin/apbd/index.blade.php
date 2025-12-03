@extends('layouts.app', ['title' => 'Data APBD Desa'])

@section('content')
@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css">

<style>
    #table-apbd tbody tr:hover { background-color: #f2f7fb; }

    .action-buttons { 
    display: flex; gap: 5px; 
    justify-content: center; 
    }
    .action-buttons .btn {
    width: 40px; 
    height: 40px; 
    font-size: 16px;
    display: flex; 
    align-items: center; 
    justify-content: center;
    padding: 0; 
    border-radius: 6px; 
    color: white;
    transition: transform 0.2s;
    }
    .action-buttons .btn-warning { 
    background-color: #FFA500; 
    border: none; 
    }
    .action-buttons .btn-danger { 
    background-color: #FF4D4F; 
    border: none; 
    }
    .action-buttons .btn:hover { 
    transform: scale(1.1); 
    }

    .pagination { 
    justify-content: flex-end !important; 
    }

    .control-bar { 
    display: flex; 
    justify-content: space-between; 
    align-items: flex-end; 
    margin-bottom: 15px; 
    flex-wrap: wrap; 
    gap: 15px; 
    }
    .left-controls { 
    display: flex; 
    flex-direction: column; 
    align-items: flex-start; 
    gap: 10px; 
    }
    .right-controls { 
    display: flex; 
    align-items: center; 
    }
    .entries-control { 
    display: flex; 
    align-items: center; 
    gap: 10px; 
    }

    .search-container { 
    position: relative; 
    width: 300px; 
    }
    .search-container .form-control { 
    padding-right: 40px; 
    }
    .clear-search {
    position: absolute; 
    right: 10px; 
    top: 50%; 
    transform: translateY(-50%);
    background: none; 
    border: none; 
    color: #999; 
    cursor: pointer; 
    display: none;
    }
    .clear-search:hover { 
    color: #333; 
    }

    .btn-download-pdf { 
    background: #28a745; 
    color: #fff; 
    border: none; 
    border-radius: 8px; 
    padding: 8px 14px; 
    display: flex; 
    align-items: center; 
    gap: 6px; 
    font-size: 14px; 
    font-weight: 500; 
    cursor: pointer; 
    transition: .3s; 
    font-family: 'Poppins', sans-serif; 
    text-decoration: none;
    }
    .btn-download-pdf:hover { 
    background: #218838; 
    color: #fff; 
    text-decoration: none; 
    }

    .btn-download-excel { 
    background: #28a745; 
    color: #fff; 
    border: none; 
    border-radius: 8px; 
    padding: 8px 14px; 
    display: flex; 
    align-items: center; 
    gap: 6px; font-size: 14px; 
    font-weight: 500; 
    cursor: pointer; 
    transition: .3s; 
    font-family: 'Poppins', sans-serif; 
    text-decoration: none;
    }
    .btn-download-excel:hover { 
    background: #218838; 
    
        color: #fff; 
    text-decoration: none; 
    }

    .badge {
        padding: 5px 10px;
        border-radius: 20px;
        font-weight: 500;
        font-size: 12px;
    }

    .bg-success { 
    background-color: #10b981 !important; 
    }
    .bg-danger { 
    background-color: #ef4444 !important; 
    }
</style>
@endpush

<div class="main-content">
    <section class="section">
        <div class="section-header"><h1>Data APBD Desa</h1></div>
        <div class="section-body">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="control-bar">
                        <div class="left-controls">
                            <a href="{{ route('apbd.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Tambah Data
                            </a>
                            <button class="btn-download-excel" onclick="downloadExcel()">
                                <i class="fas fa-file-excel"></i> Download Excel
                            </button>
                            <button class="btn-download-pdf" onclick="downloadPDF()">
                                <i class="fas fa-file-pdf"></i> Download PDF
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
                                <input type="text" class="form-control" id="custom-search" placeholder="Cari data..." value="{{ request('search') }}">
                                <button class="clear-search" id="clear-search" type="button">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped table-hover" id="table-apbd">
                            <thead class="thead-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Tahun</th>
                                    <th>Total Pendapatan</th>
                                    <th>Total Belanja</th>
                                    <th>Surplus/Defisit</th>
                                    <th>PAD (%)</th>
                                    <th>Transfer (%)</th>
                                    <th>Lainnya (%)</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($apbds as $index => $apbd)
                                <tr>
                                    <td>{{ $apbds->firstItem() + $index }}</td>
                                    <td>{{ $apbd->tahun }}</td>
                                    <td class="text-end">Rp {{ number_format($apbd->total_pendapatan, 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($apbd->total_belanja, 0, ',', '.') }}</td>
                                    <td class="text-end">
                                        <span class="badge {{ $apbd->surplus_defisit >= 0 ? 'bg-success' : 'bg-danger' }}">
                                            Rp {{ number_format($apbd->surplus_defisit, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="text-center">{{ $apbd->pendapatan_pad_persen }}%</td>
                                    <td class="text-center">{{ $apbd->pendapatan_transfer_persen }}%</td>
                                    <td class="text-center">{{ $apbd->pendapatan_lain_persen }}%</td>
                                    <td class="action-buttons">
                                        <a href="{{ route('apbd.edit', $apbd->id) }}" class="btn btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('apbd.destroy', $apbd->id) }}" method="POST"
                                              onsubmit="return confirm('Yakin ingin hapus data ini?')">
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
                            Menampilkan {{ $apbds->firstItem() ?? 0 }} hingga {{ $apbds->lastItem() ?? 0 }} dari {{ $apbds->total() }} entri
                        </div>
                        <div>{{ $apbds->links('pagination::bootstrap-4') }}</div>
                    </div>

                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
    function downloadExcel() {
        const btn = document.querySelector('.btn-download-excel');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Membuat Excel...';
        btn.disabled = true;

        try {
            const table = document.querySelector('#table-apbd').cloneNode(true);
            
            // Remove action column
            table.querySelectorAll('tr').forEach(row => {
                const cells = row.querySelectorAll('td, th');
                if (cells.length > 0) row.removeChild(cells[cells.length - 1]);
            });

            // Convert to Excel
            const wb = XLSX.utils.table_to_book(table);
            XLSX.writeFile(wb, `Data_APBD_Desa_${new Date().toISOString().split('T')[0]}.xlsx`);

        } catch(e) {
            console.error(e);
            alert('Terjadi kesalahan saat membuat Excel.');
        } finally {
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    }

    async function downloadPDF() {
        const btn = document.querySelector('.btn-download-pdf');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Membuat PDF...';
        btn.disabled = true;

        try {
            const element = document.createElement('div');
            element.style.padding = '20px';
            element.innerHTML = `<div style="text-align:center;margin-bottom:20px;">
                <h2 style="margin:0;color:#333;">Data APBD Desa</h2>
                <p style="margin:5px 0 0 0;color:#666;">Tanggal: ${new Date().toLocaleDateString('id-ID')}</p>
            </div>`;

            const table = document.querySelector('#table-apbd').cloneNode(true);
            table.querySelectorAll('tr').forEach(row => {
                const cells = row.querySelectorAll('td, th');
                if (cells.length > 0) row.removeChild(cells[cells.length - 1]);
            });

            table.style.width='100%'; table.style.borderCollapse='collapse'; table.style.fontSize='10px'; table.style.fontFamily='Arial, sans-serif';
            table.querySelectorAll('th').forEach(th=>{
                th.style.backgroundColor='#4f46e5'; th.style.color='white'; th.style.border='1px solid #3730a3';
                th.style.padding='6px'; th.style.textAlign='center'; th.style.fontWeight='bold';
            });
            table.querySelectorAll('td').forEach(td=>{
                td.style.border='1px solid #e5e7eb'; td.style.padding='5px'; td.style.verticalAlign='middle';
            });
            table.querySelectorAll('td:nth-child(3), td:nth-child(4), td:nth-child(5)').forEach(td=>{ td.style.textAlign='right'; });
            table.querySelectorAll('td:nth-child(6), td:nth-child(7), td:nth-child(8)').forEach(td=>{ td.style.textAlign='center'; });

            element.appendChild(table);

            await html2pdf().set({
                margin:[10,10,10,10],
                filename:'Data_APBD_Desa.pdf',
                image:{type:'jpeg',quality:0.8},
                html2canvas:{scale:2,useCORS:true,logging:false,allowTaint:true},
                jsPDF:{unit:'mm',format:'a4',orientation:'landscape'}
            }).from(element).save();

        } catch(e) {
            console.error(e);
            alert('Terjadi kesalahan saat membuat PDF.');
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
                searchInput.value=''; clearSearch.style.display='none';
                const url=new URL(window.location.href);
                url.searchParams.delete('search');
                window.location.href=url.toString();
            });
            searchInput.addEventListener('keypress', function(e){
                if(e.key==='Enter'){
                    const searchTerm=this.value;
                    const url=new URL(window.location.href);
                    if(searchTerm) url.searchParams.set('search', searchTerm);
                    else url.searchParams.delete('search');
                    window.location.href=url.toString();
                }
            });
            
            clearSearch.style.display = searchInput.value ? 'block' : 'none';
        }
    });
</script>
@endpush