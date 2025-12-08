@extends('layouts.landing.app')

@section('content')

<style>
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

    .gallery-header {
        margin-bottom: 2rem;
        margin-top: -1rem;
    }

    .gallery-title {
        font-size: 2.8rem;
        font-weight: 600;
        color: #2E7D32;
        line-height: 1.1;
        margin-bottom: 0.5rem;
        font-family: 'Poppins', sans-serif;
    }

    .gallery-header p {
        font-size: 1.1rem;
        color: #666;
        margin-bottom: 0;
        font-family: 'Open Sans', sans-serif;
    }

    .ppid-top {
        background: #fff;
        border-radius: 14px;
        padding: 35px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        flex-wrap: wrap;
        gap: 60px;
    }

    .ppid-text {
        flex: 1;
        min-width: 350px;
        max-width: 45%;
    }

    .ppid-text h2 {
        font-size: 2.5rem;
        font-weight: 700;
        color: #2E7D32;
        margin-bottom: 15px;
        font-family: 'Poppins', sans-serif;
    }

    .ppid-text p {
        color: #333;
        font-size: 1.1rem;
        line-height: 1.7;
        text-align: left;
        font-family: 'Open Sans', sans-serif;
        margin-bottom: 30px;
    }

    .ppid-icons-container {
        flex: 1;
        min-width: 350px;
        max-width: 45%;
        display: flex;
        justify-content: space-between;
        gap: 20px;
        margin-top: 10px;
    }

    .ppid-icon-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 25px 20px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        text-decoration: none;
        color: inherit;
        flex: 1;
        text-align: center;
        min-width: 140px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 1px solid #e5e7eb;
    }

    .ppid-icon-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
        text-decoration: none;
        color: inherit;
        border-color: #2E7D32;
    }

    .ppid-icon-card img {
        width: 65px;
        height: 65px;
        object-fit: contain;
        margin-bottom: 18px;
    }

    .ppid-icon-card h5 {
        font-weight: 600;
        font-size: 0.85rem;
        color: #2E7D32;
        line-height: 1.4;
        font-family: 'Poppins', sans-serif;
        margin: 0;
        text-align: center;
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
        display: inline-block;
    }
    
    .btn-primary:hover { 
        background: linear-gradient(135deg, #1B5E20, #388E3C);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(46, 125, 50, 0.2);
        color: #fff;
        text-decoration: none;
    }

    .btn-ajukan {
        background: white;
        color: #2E7D32;
        border: 2px solid white;
        padding: 10px 24px;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-block;
        transition: all 0.3s ease;
        font-family: 'Poppins', sans-serif;
    }

    .btn-ajukan:hover {
        background: rgba(255, 255, 255, 0.9);
        color: #2E7D32;
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }

    .ppid-content {
        font-family: 'Open Sans', sans-serif;
        line-height: 1.6;
        color: #333;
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
        font-size: 0.9rem;
        font-family: 'Open Sans', sans-serif;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .informasi-actions {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    .btn-view {
        background: #f8fafc;
        color: #2E7D32;
        border: 1px solid #2E7D32;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.85rem;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s ease;
        text-align: center;
        font-family: 'Open Sans', sans-serif;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        white-space: nowrap;
    }

    .btn-view:hover {
        background: #2E7D32;
        color: #fff;
        border-color: #2E7D32;
        text-decoration: none;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(46, 125, 50, 0.2);
    }

    .btn-download {
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        color: #fff;
        border: none;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 0.85rem;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s ease;
        text-align: center;
        font-family: 'Open Sans', sans-serif;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        white-space: nowrap;
    }

    .btn-download:hover {
        background: linear-gradient(135deg, #1B5E20, #388E3C);
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(46, 125, 50, 0.2);
        color: #fff;
        text-decoration: none;
    }

    .btn-view i, .btn-download i {
        font-size: 12px;
    }

    .no-file {
        color: #888;
        font-size: 0.85rem;
        font-style: italic;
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
        max-width: 800px; 
        max-height: 85vh;
        box-shadow: 0 20px 40px rgba(0,0,0,0.3);
        display: flex;
        flex-direction: column;
    }

    .custom-modal-header {
        padding: 18px 22px; 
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
        font-size: 1.2rem; 
        font-family: 'Poppins', sans-serif;
        margin: 0;
        line-height: 1.3;
    }

    .custom-close-btn {
        background: none;
        border: none;
        font-size: 1.3rem; 
        color: #6b7280;
        cursor: pointer;
        padding: 5px;
        line-height: 1;
        transition: all 0.3s ease;
        width: 32px; 
        height: 32px; 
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
        padding: 30px; 
        text-align: center;
        background: #f8f9fa;
    }

    .file-not-supported i {
        font-size: 2.5rem; 
        color: #6b7280;
        margin-bottom: 12px; 
    }

    .file-not-supported h5 {
        color: #374151;
        margin-bottom: 8px;
        font-family: 'Poppins', sans-serif;
        font-size: 1.1rem; 
    }

    .file-not-supported p {
        color: #6b7280;
        margin-bottom: 15px; 
        font-family: 'Open Sans', sans-serif;
        font-size: 0.95rem; 
    }

    .loading-spinner {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        height: 100%;
        padding: 30px; 
        text-align: center;
        background: #f8f9fa;
    }

    .loading-spinner i {
        font-size: 1.8rem; 
        color: #2E7D32;
        margin-bottom: 12px; 
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    .pengajuan-container {
        margin-top: 25px;
        padding: 22px;
        background: linear-gradient(135deg, #2E7D32, #4CAF50);
        border-radius: 14px;
        text-align: center;
        color: white;
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        max-width: 600px; 
        margin-left: auto;
        margin-right: auto;
    }
    
    .pengajuan-title {
        font-size: 1.3rem;
        font-weight: 600;
        margin-bottom: 8px;
        font-family: 'Poppins', sans-serif;
        color: white;
    }
    
    .pengajuan-desc {
        font-size: 0.9rem;
        margin-bottom: 15px;
        opacity: 0.9;
        font-family: 'Open Sans', sans-serif;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
        color: white;
    }

    @media (max-width: 992px) {
        .ppid-top {
            flex-direction: column;
            align-items: flex-start;
            text-align: left;
            gap: 40px;
        }
        
        .ppid-text {
            max-width: 100%;
            text-align: left;
        }
        
        .ppid-icons-container {
            max-width: 100%;
            justify-content: space-between;
            margin-top: 0;
        }
        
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
            gap: 12px;
            margin-top: 20px;
        }
        
        .informasi-actions {
            width: 100%;
            justify-content: flex-start;
        }
        
        .pengajuan-container {
            margin-top: 20px;
            padding: 20px;
            max-width: 95%;
        }
        
        .pengajuan-title {
            font-size: 1.2rem;
        }
        
        .custom-modal-content {
            max-width: 90%;
            max-height: 80vh;
        }
    }

    @media (max-width: 768px) {
        .ppid-top {
            gap: 30px;
            padding: 25px;
        }
        
        .ppid-text h2 {
            font-size: 2.2rem;
        }
        
        .ppid-icons-container {
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }
        
        .ppid-icon-card {
            min-width: 250px;
            max-width: 300px;
            width: 100%;
        }
        
        .gallery-title {
            font-size: 2.2rem;
        }
        
        .informasi-card {
            padding: 20px;
        }
        
        .pengajuan-container {
            padding: 18px;
            margin-top: 18px;
            max-width: 95%;
        }
        
        .pengajuan-title {
            font-size: 1.15rem;
        }
        
        .pengajuan-desc {
            font-size: 0.85rem;
        }
        
        .btn-ajukan {
            padding: 9px 20px;
            font-size: 0.85rem;
        }
        
        .custom-modal-content {
            width: 95%;
            max-width: 95%;
            max-height: 75vh;
        }
        
        .custom-modal-header {
            padding: 15px 18px;
        }
        
        .custom-modal-title {
            font-size: 1.1rem;
        }
        
        .file-not-supported {
            padding: 25px;
        }
        
        .file-not-supported i {
            font-size: 2.2rem;
        }
    }

    @media (max-width: 576px) {
        .gallery-title { 
            font-size: 1.8rem; 
        }
        
        .gallery-header p {
            font-size: 1rem;
        }
        
        .container-main {
            padding: 15px;
        }
        
        .ppid-top {
            padding: 20px;
        }
        
        .informasi-card {
            padding: 18px;
            min-height: 160px;
        }

        .ppid-icons-container {
            gap: 10px;
        }

        .ppid-icon-card {
            padding: 20px 15px;
        }

        .ppid-icon-card img {
            width: 60px;
            height: 60px;
            margin-bottom: 15px;
        }

        .ppid-icon-card h5 {
            font-size: 0.8rem;
        }

        .informasi-title {
            font-size: 1.2rem;
        }

        .informasi-desc {
            font-size: 0.95rem;
            margin-bottom: 50px;
        }

        .informasi-date {
            font-size: 0.85rem;
        }

        .btn-view, .btn-download {
            padding: 5px 10px;
            font-size: 0.8rem;
        }
        
        .btn-view i, .btn-download i {
            font-size: 11px;
        }
        
        .informasi-bottom {
            left: 18px;
            right: 18px;
            bottom: 18px;
        }
        
        .pengajuan-container {
            padding: 16px;
            margin-top: 16px;
            max-width: 100%;
        }
        
        .pengajuan-title {
            font-size: 1.05rem;
            margin-bottom: 6px;
        }
        
        .pengajuan-desc {
            font-size: 0.8rem;
            margin-bottom: 12px;
        }
        
        .btn-ajukan {
            padding: 8px 18px;
            font-size: 0.8rem;
        }
        
        .custom-modal-content {
            width: 98%;
            max-width: 98%;
            max-height: 70vh;
        }
        
        .custom-modal-header {
            padding: 12px 15px;
        }
        
        .custom-modal-title {
            font-size: 1rem;
        }
        
        .custom-close-btn {
            width: 28px;
            height: 28px;
            font-size: 1.1rem;
        }
        
        .file-not-supported {
            padding: 20px;
        }
        
        .file-not-supported i {
            font-size: 1.8rem;
        }
        
        .file-not-supported h5 {
            font-size: 1rem;
        }
        
        .file-not-supported p {
            font-size: 0.85rem;
        }
    }
</style>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Open+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css" rel="stylesheet">

<div class="container-main">
    
    <div class="ppid-top">
        <div class="ppid-text">
            <h2>PPID</h2>
            <p class="ppid-content">
                Pejabat Pengelola Informasi dan Dokumentasi (PPID) adalah pejabat yang bertanggung jawab di bidang penyimpanan,
                pendokumentasian, penyediaan, dan/atau pelayanan informasi di badan publik. PPID Desa Manggalung berkomitmen
                untuk memberikan pelayanan informasi yang transparan dan akuntabel kepada masyarakat.
            </p>
            <a href="{{ route('ppid.dasar-hukum') }}" class="btn-primary">
                <i class="bi bi-journal-text me-2"></i> Dasar Hukum PPID
            </a>
        </div>

        <div class="ppid-icons-container">
            <a href="{{ route('ppid.berkala') }}" class="ppid-icon-card">
                <img src="{{ asset('img/berkala.png') }}" alt="Informasi Berkala" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iODAiIGhlaWdodD0iODAiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTEyIDIyQzE3LjUyMjggMjIgMjIgMTcuNTIyOCAyMiAxMkMyMiA2LjQ3NzE1IDE3LjUyMjggMiAxMiAyQzYuNDc3MTUgMiAyIDYuNDc3MTUgMiAxMkMyIDE3LjUyMjggNi40NzcxNSAyMiAxMiAyMloiIGZpbGw9IiMyRTdEMzIiIGZpbGwtb3BhY2l0eT0iMC4xIi8+CjxwYXRoIGQ9Ik0xMiAxNkMxNC4yMDkxIDE2IDE2IDE0LjIwOTEgMTYgMTJDMTYgOS43OTA4NiAxNC4yMDkxIDggMTIgOEM5Ljc5MDg2IDggOCA5Ljc5MDg2IDggMTJDOCAxNC4yMDkxIDkuNzkwODYgMTYgMTIgMTZaIiBmaWxsPSIjMkU3RDMyIi8+CjxwYXRoIGQ9Ik0xMiA3VjEzIiBzdHJva2U9IiMyRTdEMzIiIHN0cm9rZS13aWR0aD0iMiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIi8+CjxwYXRoIGQ9Ik03IDEySDE3IiBzdHJva2U9IiMyRTdEMzIiIHN0cm9rZS13aWR0aD0iIiBzdHJva2UtbGluZWNhcD0icm91bmQiLz4KPC9zdmc+Cg=='">
                <h5>INFORMASI SECARA BERKALA</h5>
            </a>

            <a href="{{ route('ppid.serta') }}" class="ppid-icon-card">
                <img src="{{ asset('img/serta.png') }}" alt="Informasi Serta Merta" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iODAiIGhlaWdodD0iODAiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTEyIDIyQzE3LjUyMjggMjIgMjIgMTcuNTIyOCAyMiAxMkMyMiA2LjQ3NzE1IDE3LjUyMjggMiAxMiAyQzYuNDc3MTUgMiAyIDYuNDc3MTUgMiAxMkMyIDE3LjUyMjggNi40NzcxNSAyMiAxMiAyMloiIGZpbGw9IiMyRTdEMzIiIGZpbGwtb3BhY2l0eT0iMC4xIi8+CjxwYXRoIGQ9Ik0xMiA2VjEyTDE2IDE0IiBzdHJva2U9IiMyRTdEMzIiIHN0cm9rZS13aWR0aD0iMiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+Cjwvc3ZnPgo='">
                <h5>INFORMASI SERTA MERTA</h5>
            </a>

            <a href="{{ route('ppid.setiap') }}" class="ppid-icon-card">
                <img src="{{ asset('img/setiap.png') }}" alt="Informasi Setiap Saat" onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iODAiIGhlaWdodD0iODAiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj4KPHBhdGggZD0iTTEyIDIyQzE3LjUyMjggMjIgMjIgMTcuNTIyOCAyMiAxMkMyMiA2LjQ3NzE1IDE3LjUyMjggMiAxMiAyQzYuNDc3MTUgMiAyIDYuNDc3MTUgMiAxMkMyIDE3LjUyMjggNi40NzcxNSAyMiAxMiAyMloiIGZpbGw9IiMyRTdEMzIiIGZpbGwtb3BhY2l0eT0iMC4xIi8+CjxwYXRoIGQ9Ik0xNSAxMEwxMSAxNEw5IDEyIiBzdHJva2U9IiMyRTdEMzIiIHN0cm9rZS13aWR0aD0iMiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIi8+Cjwvc3ZnPgo='">
                <h5>INFORMASI SETIAP SAAT</h5>
            </a>
        </div>
    </div>

    <h5 class="section-title">
        <i class="bi bi-info-circle"></i>
        Informasi Publik Terbaru
    </h5>
    <p class="ppid-content text-muted" style="margin-bottom: 20px;">
        Update informasi publik resmi dari Desa Manggalung
    </p>
    
    @php
        $ppidsData = $ppids ?? collect();
    @endphp

    @if($ppidsData->isNotEmpty())
        <div class="informasi-container">
            @foreach($ppidsData as $ppid)
            <div class="informasi-card">
                <div class="informasi-title">{{ $ppid->judul ?? 'Judul Tidak Tersedia' }}</div>
                <div class="informasi-desc">{{ Str::limit($ppid->deskripsi ?? 'Deskripsi tidak tersedia', 250) }}</div>
                
                <div class="informasi-bottom">
                    <div class="informasi-date">
                        <i class="bi bi-calendar"></i>
                        @if(isset($ppid->tanggal))
                            {{ \Carbon\Carbon::parse($ppid->tanggal)->translatedFormat('d F Y') }}
                        @else
                            Tanggal tidak tersedia
                        @endif
                    </div>
                    
                    <div class="informasi-actions">
                        @if(!empty($ppid->file))
                            <button class="btn-view" onclick="showFileModal('{{ asset('storage/' . $ppid->file) }}', '{{ $ppid->judul ?? 'Berkas' }}')">
                                <i class="bi bi-eye"></i> Lihat Berkas
                            </button>
                            <a href="{{ asset('storage/' . $ppid->file) }}" download class="btn-download">
                                <i class="bi bi-download"></i> Unduh
                            </a>
                        @else
                            <span class="no-file">Tidak ada berkas tersedia</span>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>
            @if($ppids === null)
                <strong>Error:</strong> Data tidak dapat dimuat. Silakan hubungi administrator.
            @else
                Belum ada data PPID yang ditambahkan.
            @endif
        </div>
    @endif

    <div class="pengajuan-container">
        <h3 class="pengajuan-title">
            Ingin mengajukan permohonan informasi?
        </h3>
        <p class="pengajuan-desc">
            Ajukan permohonan informasi publik secara resmi melalui PPID Desa Manggalung
        </p>
        <a href="{{ route('userindex') }}" class="btn-ajukan">
            Ajukan Permohonan Informasi
        </a>
    </div>
</div>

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
                    <a href="#" id="directDownload" class="btn-primary" style="padding: 8px 16px; font-size: 0.9rem;">
                        <i class="bi bi-download me-1"></i> Unduh Berkas
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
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

document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('fileModal');
    
    modal.addEventListener('click', function(event) {
        if (event.target === modal) {
            closeFileModal();
        }
    });
    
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
@endsection