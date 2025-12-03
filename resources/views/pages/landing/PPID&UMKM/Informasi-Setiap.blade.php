@extends('layouts.landing.app')

@push('styles')
<style>
    /* Import font yang sama dengan halaman utama */
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Open+Sans:wght@400;500;600&display=swap');

    body { 
        background-color: #f8fafc; 
        font-family: 'Poppins', 'Segoe UI', Arial, sans-serif; 
        color: #333;
    }
    
    .container-main { 
        max-width: 1400px; 
        margin: auto; 
        padding: 20px; 
    }

    /* Tombol Kembali dipindah ke bawah */
    .back-button-container {
        margin-top: 40px;
        margin-bottom: 20px;
        text-align: left;
    }

    .informasi-container {
        display: flex;
        flex-direction: column;
        gap: 20px;
        margin-top: 10px;
    }

    .informasi-card {
        background: #fff;
        border-radius: 14px;
        padding: 30px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        border: 1px solid #e5e7eb;
        width: 100%;
        position: relative;
        min-height: 200px;
    }

    .informasi-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 28px rgba(0,0,0,0.15);
        border-color: #2E7D32;
    }

    .informasi-title {
        color: #2E7D32;
        font-weight: 600;
        margin-bottom: 15px;
        font-size: 1.3rem;
        font-family: 'Poppins', sans-serif;
        line-height: 1.4;
    }

    .informasi-desc {
        color: #666;
        margin-bottom: 40px;
        font-family: 'Open Sans', sans-serif;
        line-height: 1.6;
        font-size: 1rem;
        padding-right: 200px;
    }

    .informasi-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: absolute;
        bottom: 30px;
        left: 30px;
        right: 30px;
    }

    .informasi-date {
        color: #888;
        font-size: 0.95rem;
        font-family: 'Open Sans', sans-serif;
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .informasi-actions {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: nowrap;
    }

    .btn-view {
        background: #f8fafc;
        color: #2E7D32;
        border: 1px solid #2E7D32;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 13px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s ease;
        text-align: center;
        font-family: 'Open Sans', sans-serif;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .btn-view:hover {
        background: #2E7D32;
        color: #fff;
        border-color: #2E7D32;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(46, 125, 50, 0.2);
    }

    .btn-download {
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        color: #fff;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 13px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s ease;
        text-align: center;
        font-family: 'Open Sans', sans-serif;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .btn-download:hover {
        background: linear-gradient(135deg, #1B5E20, #388E3C);
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(46, 125, 50, 0.2);
        color: #fff;
        text-decoration: none;
    }

    .btn-view i, .btn-download i {
        font-size: 14px;
    }

    .no-file {
        color: #888;
        font-size: 0.9rem;
        font-style: italic;
        white-space: nowrap;
    }

    /* Sub-items styling */
    .sub-items-container {
        margin-top: 25px;
    }

    .sub-item {
        background: #f8fafc;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 15px;
        border: 1px solid #e5e7eb;
        position: relative;
        min-height: 120px;
    }

    .sub-item:last-child {
        margin-bottom: 0;
    }

    .sub-title {
        color: #2E7D32;
        font-weight: 600;
        margin-bottom: 10px;
        font-size: 1.1rem;
        font-family: 'Poppins', sans-serif;
    }

    .sub-desc {
        color: #666;
        margin-bottom: 40px;
        font-family: 'Open Sans', sans-serif;
        line-height: 1.6;
        font-size: 0.95rem;
        padding-right: 200px;
    }

    .sub-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: absolute;
        bottom: 20px;
        left: 20px;
        right: 20px;
    }

    .sub-actions {
        display: flex;
        gap: 10px;
        align-items: center;
        margin-left: auto;
        flex-wrap: nowrap;
    }

    .btn-primary { 
        background: linear-gradient(135deg, #2E7D32, #4CAF50); 
        color: #fff; 
        border: none; 
        padding: 12px 24px; 
        border-radius: 8px; 
        font-size: 14px; 
        cursor: pointer; 
        font-weight: 600;
        transition: all 0.3s ease;
        text-align: center;
        font-family: 'Poppins', sans-serif;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    .btn-primary:hover { 
        background: linear-gradient(135deg, #1B5E20, #388E3C);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(46, 125, 50, 0.2);
        color: #fff;
        text-decoration: none;
    }

    .alert {
        background: #fff;
        border-radius: 14px;
        padding: 25px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        border: 1px solid #e5e7eb;
        font-weight: 500;
        text-align: left;
        font-family: 'Open Sans', sans-serif;
        margin-bottom: 25px;
    }
    
    .alert-info {
        background: #d1ecf1;
        color: #0c5460;
        border-left: 4px solid #17a2b8;
    }

    .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border-left: 4px solid #dc3545;
    }

    .section-title {
        color: #2E7D32;
        font-weight: 600;
        margin-bottom: 10px;
        font-size: 1.3rem;
        font-family: 'Poppins', sans-serif;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-subtitle {
        color: #666;
        font-size: 1.1rem;
        font-family: 'Open Sans', sans-serif;
        margin-bottom: 20px;
    }

    /* Custom Modal Styling */
    .custom-modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 9999;
        align-items: center;
        justify-content: center;
        padding: 20px;
        box-sizing: border-box;
    }

    .custom-modal.show {
        display: flex;
    }

    .custom-modal-content {
        background: white;
        border-radius: 14px;
        width: 90%;
        max-width: 1000px;
        max-height: 90vh;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        display: flex;
        flex-direction: column;
    }

    .custom-modal-header {
        padding: 20px 25px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #f8fafc;
        border-radius: 14px 14px 0 0;
        flex-shrink: 0;
    }

    .custom-modal-title {
        color: #2E7D32;
        font-weight: 600;
        font-size: 1.3rem;
        font-family: 'Poppins', sans-serif;
        margin: 0;
        line-height: 1.3;
    }

    .custom-close-btn {
        background: none;
        border: none;
        font-size: 1.5rem;
        color: #6b7280;
        cursor: pointer;
        padding: 5px;
        line-height: 1;
        transition: all 0.3s ease;
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
    }

    .custom-close-btn:hover {
        color: #374151;
        background: #f1f5f9;
    }

    .custom-modal-body {
        flex: 1;
        padding: 0;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }

    .file-preview-container {
        flex: 1;
        width: 100%;
        border-radius: 0 0 14px 14px;
        overflow: hidden;
        background: #f8f9fa;
        position: relative;
    }

    .file-iframe {
        width: 100%;
        height: 100%;
        border: none;
        background: white;
    }

    .file-not-supported {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        padding: 40px;
        text-align: center;
        background: #f8f9fa;
    }

    .file-not-supported i {
        font-size: 3rem;
        color: #6b7280;
        margin-bottom: 15px;
    }

    .file-not-supported h5 {
        color: #374151;
        margin-bottom: 10px;
        font-family: 'Poppins', sans-serif;
    }

    .file-not-supported p {
        color: #6b7280;
        margin-bottom: 20px;
        font-family: 'Open Sans', sans-serif;
    }

    .loading-spinner {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        padding: 40px;
        text-align: center;
        background: #f8f9fa;
    }

    .loading-spinner i {
        font-size: 2rem;
        color: #2E7D32;
        margin-bottom: 15px;
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    /* Responsive Design */
    @media (max-width: 992px) {
        .informasi-card {
            padding: 25px;
            min-height: 180px;
        }
        
        .informasi-desc {
            padding-right: 0;
            margin-bottom: 60px;
        }
        
        .informasi-bottom {
            position: static;
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
            margin-top: 20px;
        }
        
        .informasi-actions {
            width: 100%;
            justify-content: flex-start;
            flex-wrap: wrap;
        }
        
        .sub-item {
            min-height: 140px;
        }
        
        .sub-desc {
            padding-right: 0;
            margin-bottom: 50px;
        }
        
        .sub-bottom {
            position: static;
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
            margin-top: 20px;
        }
        
        .sub-actions {
            width: 100%;
            justify-content: flex-start;
            margin-left: 0;
            flex-wrap: wrap;
        }
        
        /* Untuk layar kecil, tombol full width */
        .btn-view, .btn-download {
            flex: 1;
            min-width: 120px;
            text-align: center;
        }
        
        /* Tombol kembali responsif */
        .back-button-container {
            margin-top: 30px;
        }
    }

    @media (max-width: 768px) {
        .container-main {
            padding: 15px;
        }
        
        .informasi-card {
            padding: 20px;
        }
        
        .section-title {
            font-size: 1.2rem;
        }
        
        .section-subtitle {
            font-size: 1rem;
        }
        
        .sub-item {
            padding: 15px;
        }
        
        /* Perbaikan untuk tombol yang terpotong */
        .informasi-actions, .sub-actions {
            gap: 8px;
        }
        
        .btn-view, .btn-download {
            padding: 8px 12px;
            font-size: 12px;
        }
        
        .btn-view i, .btn-download i {
            font-size: 12px;
        }
        
        /* Tombol kembali responsif */
        .back-button-container {
            margin-top: 25px;
        }
    }

    @media (max-width: 576px) {
        .informasi-card {
            padding: 18px;
            min-height: 160px;
        }
        
        .informasi-title {
            font-size: 1.2rem;
        }
        
        .informasi-date {
            font-size: 0.85rem;
        }
        
        .sub-title {
            font-size: 1rem;
        }
        
        .sub-desc {
            font-size: 0.9rem;
            margin-bottom: 40px;
        }
        
        .btn-view, .btn-download {
            padding: 7px 10px;
            font-size: 11px;
            gap: 4px;
        }
        
        .btn-primary {
            padding: 10px 18px;
            font-size: 13px;
        }
        
        /* Untuk layar sangat kecil, tombol bisa bertumpuk */
        .informasi-actions, .sub-actions {
            flex-direction: column;
            width: 100%;
        }
        
        .btn-view, .btn-download {
            width: 100%;
            justify-content: center;
        }
        
        /* Tombol kembali responsif */
        .back-button-container {
            margin-top: 20px;
            text-align: center;
        }
    }
</style>

<!-- Tambahkan Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
@endpush

@section('content')
<div class="container-main">
    <h5 class="section-title">
        <i class="bi bi-info-circle"></i>
        Informasi Publik Setiap Saat
    </h5>
    <p class="section-subtitle">
        Informasi yang dapat diakses setiap saat oleh publik
    </p>
    
    @php
        // Cek apakah $setiaps null atau bukan collection
        $setiapsData = $setiaps ?? collect();
        $isEmpty = $setiapsData->isEmpty();
    @endphp

    @if($setiaps === null)
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle me-2"></i>
            <strong>Error:</strong> Data tidak dapat dimuat. Silakan hubungi administrator.
        </div>
    @elseif($isEmpty)
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            Belum ada informasi setiap saat.
        </div>
    @else
        <div class="informasi-container">
            @foreach($setiapsData as $ppid)
                @php
                    // Cek apakah $ppid dan propertinya ada
                    $hasSubItems = isset($ppid->sub_items) && $ppid->sub_items->isNotEmpty();
                    $hasFile = isset($ppid->file) && !empty($ppid->file);
                    $judul = $ppid->judul ?? 'Judul Tidak Tersedia';
                    $deskripsi = $ppid->deskripsi ?? 'Deskripsi tidak tersedia';
                    $tanggal = isset($ppid->tanggal) ? $ppid->tanggal : null;
                @endphp
                
                <div class="informasi-card">
                    <div class="informasi-title">{{ $judul }}</div>
                    
                    <div class="informasi-desc">{{ Str::limit($deskripsi, 250) }}</div>
                    
                    <!-- Sub-items ditampilkan langsung -->
                    @if($hasSubItems)
                        <div class="sub-items-container">
                            @foreach($ppid->sub_items as $sub)
                                @php
                                    $subJudul = $sub->judul ?? 'Sub Judul Tidak Tersedia';
                                    $subDeskripsi = $sub->deskripsi ?? 'Sub Deskripsi tidak tersedia';
                                    $subFile = $sub->file ?? null;
                                @endphp
                                
                                <div class="sub-item">
                                    <h6 class="sub-title">{{ $subJudul }}</h6>
                                    <p class="sub-desc">{{ $subDeskripsi }}</p>
                                    
                                    <div class="sub-bottom">
                                        @if($subFile)
                                            <div class="sub-actions">
                                                <button type="button" class="btn-view" onclick="showFileModal('{{ asset('storage/' . $subFile) }}', '{{ $subJudul }}')">
                                                    <i class="bi bi-eye"></i> Lihat Berkas
                                                </button>
                                                <a href="{{ asset('storage/' . $subFile) }}" class="btn-download" download>
                                                    <i class="bi bi-download"></i> Unduh
                                                </a>
                                            </div>
                                        @else
                                            <div class="sub-actions">
                                                <span class="no-file">Tidak ada berkas tersedia</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @elseif($hasFile)
                        <!-- Tombol untuk file utama di kanan bawah -->
                        <div class="informasi-bottom">
                            @if($tanggal)
                                <div class="informasi-date">
                                    <i class="bi bi-calendar"></i>
                                    {{ $tanggal instanceof \Carbon\Carbon ? $tanggal->translatedFormat('d F Y') : \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
                                </div>
                            @endif
                            
                            <div class="informasi-actions">
                                <button type="button" class="btn-view" onclick="showFileModal('{{ asset('storage/' . $ppid->file) }}', '{{ $judul }}')">
                                    <i class="bi bi-eye"></i> Lihat Berkas
                                </button>
                                <a href="{{ asset('storage/' . $ppid->file) }}" class="btn-download" download>
                                    <i class="bi bi-download"></i> Unduh
                                </a>
                            </div>
                        </div>
                    @else
                        <!-- Tidak ada file -->
                        <div class="informasi-bottom">
                            @if($tanggal)
                                <div class="informasi-date">
                                    <i class="bi bi-calendar"></i>
                                    {{ $tanggal instanceof \Carbon\Carbon ? $tanggal->translatedFormat('d F Y') : \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
                                </div>
                            @endif
                            
                            <div class="informasi-actions">
                                <span class="no-file">Tidak ada berkas tersedia</span>
                            </div>
                        </div>
                    @endif
                    
                    <!-- Untuk card dengan sub-items, tanggal berada di bawah sub-items -->
                    @if($hasSubItems)
                        <div class="informasi-bottom">
                            @if($tanggal)
                                <div class="informasi-date">
                                    <i class="bi bi-calendar"></i>
                                    {{ $tanggal instanceof \Carbon\Carbon ? $tanggal->translatedFormat('d F Y') : \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
    
    <!-- Tombol Kembali dipindah ke bawah -->
    <div class="back-button-container">
        <a href="{{ route('ppid') }}" class="btn-primary">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke PPID
        </a>
    </div>
</div>

<!-- Modal untuk melihat file -->
<div id="fileModal" class="custom-modal">
    <div class="custom-modal-content">
        <div class="custom-modal-header">
            <h5 class="custom-modal-title" id="fileModalTitle">Pratinjau Berkas PPID</h5>
            <button type="button" class="custom-close-btn" onclick="closeFileModal()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="custom-modal-body">
            <div class="file-preview-container">
                <div id="loadingSpinner" class="loading-spinner" style="display: none;">
                    <i class="bi bi-arrow-clockwise"></i>
                    <p>Memuat berkas...</p>
                </div>
                <iframe id="fileFrame" class="file-iframe" src="" style="display: none;"></iframe>
                <div id="fileNotSupported" class="file-not-supported" style="display: none;">
                    <i class="bi bi-file-earmark-x"></i>
                    <h5>Berkas Tidak Dapat Ditampilkan</h5>
                    <p>Format berkas ini tidak dapat ditampilkan dalam pratinjau.</p>
                    <a href="#" id="directDownload" class="btn-primary">
                        <i class="bi bi-download me-2"></i> Unduh Berkas
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Fungsi untuk modal file viewer
function showFileModal(fileUrl, title) {
    console.log('Membuka modal untuk:', fileUrl, title);
    
    const modal = document.getElementById('fileModal');
    const modalTitle = document.getElementById('fileModalTitle');
    const fileFrame = document.getElementById('fileFrame');
    const fileNotSupported = document.getElementById('fileNotSupported');
    const directDownload = document.getElementById('directDownload');
    const loadingSpinner = document.getElementById('loadingSpinner');
    
    fileFrame.style.display = 'none';
    fileNotSupported.style.display = 'none';
    loadingSpinner.style.display = 'flex';
    
    modalTitle.textContent = title || 'Pratinjau Berkas PPID';
    
    modal.classList.add('show');
    document.body.style.overflow = 'hidden';
    
    console.log('File URL:', fileUrl);
    
    if (fileUrl.toLowerCase().endsWith('.pdf')) {
        const pdfViewerUrl = `https://docs.google.com/gview?url=${encodeURIComponent(fileUrl)}&embedded=true`;
        console.log('PDF Viewer URL:', pdfViewerUrl);
        
        fileFrame.src = pdfViewerUrl;
        fileFrame.onload = function() {
            console.log('PDF berhasil dimuat');
            loadingSpinner.style.display = 'none';
            fileFrame.style.display = 'block';
        };
        fileFrame.onerror = function() {
            console.log('Error memuat PDF');
            loadingSpinner.style.display = 'none';
            showFallback(fileUrl);
        };
    } 
    else if (fileUrl.toLowerCase().match(/\.(jpg|jpeg|png|gif|bmp|webp)$/)) {
        fileFrame.src = fileUrl;
        fileFrame.onload = function() {
            console.log('Gambar berhasil dimuat');
            loadingSpinner.style.display = 'none';
            fileFrame.style.display = 'block';
        };
        fileFrame.onerror = function() {
            console.log('Error memuat gambar');
            loadingSpinner.style.display = 'none';
            showFallback(fileUrl);
        };
    }
    else if (fileUrl.toLowerCase().match(/\.(txt|html|htm)$/)) {
        fileFrame.src = fileUrl;
        fileFrame.onload = function() {
            console.log('File teks berhasil dimuat');
            loadingSpinner.style.display = 'none';
            fileFrame.style.display = 'block';
        };
        fileFrame.onerror = function() {
            console.log('Error memuat file teks');
            loadingSpinner.style.display = 'none';
            showFallback(fileUrl);
        };
    }
    else {
        console.log('Format file tidak didukung untuk preview');
        loadingSpinner.style.display = 'none';
        showFallback(fileUrl);
    }
}

function showFallback(fileUrl) {
    const fileFrame = document.getElementById('fileFrame');
    const fileNotSupported = document.getElementById('fileNotSupported');
    const directDownload = document.getElementById('directDownload');
    
    fileFrame.style.display = 'none';
    fileNotSupported.style.display = 'flex';
    directDownload.href = fileUrl;
    directDownload.setAttribute('download', '');
    directDownload.onclick = function() {
        console.log('Download file:', fileUrl);
    };
}

function closeFileModal() {
    console.log('Menutup modal');
    
    const modal = document.getElementById('fileModal');
    const fileFrame = document.getElementById('fileFrame');
    const fileNotSupported = document.getElementById('fileNotSupported');
    const loadingSpinner = document.getElementById('loadingSpinner');
    
    modal.classList.remove('show');
    document.body.style.overflow = '';
    
    setTimeout(function() {
        fileFrame.src = '';
        fileFrame.style.display = 'none';
        fileNotSupported.style.display = 'none';
        loadingSpinner.style.display = 'none';
    }, 300);
}

// Inisialisasi saat DOM siap
document.addEventListener('DOMContentLoaded', function() {
    // Modal event listeners
    const modal = document.getElementById('fileModal');
    
    if (modal) {
        modal.addEventListener('click', function(event) {
            if (event.target === modal) {
                closeFileModal();
            }
        });
    }
    
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            closeFileModal();
        }
    });
    
    console.log('Event listeners berhasil dipasang');
});

window.addEventListener('load', function() {
    closeFileModal();
});
</script>
@endpush