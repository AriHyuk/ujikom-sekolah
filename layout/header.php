<?php 
// Pastikan session sudah dimulai di file yang memanggil header ini, atau mulai di sini jika belum.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set base_url untuk mempermudah pemanggilan asset/link (asumsi project ada di root atau folder tertentu)
// Sesuaikan bagian '/project-php/kopetensi-sekolah' dengan path lokal jika perlu, 
// tapi karena kita panggil relatif dari modul, kita pakai variabel untuk navigasi.
// Contoh: $base_url = "http://localhost/project-php/kopetensi-sekolah";
// Tapi untuk simple, kita asumsikan pemanggilan header.php ini selalu dari dalam subfolder (seperti /siswa/, /guru/)
// sehingga path '../' aman digunakan.
?>
<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'SIAKAD Sekolah' ?></title> 
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #334155;
            overflow-x: hidden;
        }

        /* Styling Seragam untuk Card & Table */
        .main-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .table thead th {
            background-color: #f1f5f9;
            color: #64748b;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            padding: 1.25rem 1rem;
            border: none;
        }
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }
        .btn-action {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            transition: 0.3s;
        }
        .search-box {
            background-color: #f1f5f9;
            border: none;
            border-radius: 12px;
            padding-left: 2.5rem;
        }
        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        /* Sidebar Styling (Khusus Dashboard) */
        #sidebar-wrapper {
            min-height: 100vh;
            width: 260px;
            margin-left: -260px;
            background: #0d2850;
            transition: margin 0.25s ease-out;
            position: fixed;
            z-index: 1000;
        }
        #sidebar-wrapper .sidebar-heading {
            padding: 1.5rem 1.25rem;
            font-size: 1.2rem;
            font-weight: bold;
            color: white;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        #sidebar-wrapper .list-group {
            width: 260px;
        }
        #sidebar-wrapper .list-group-item {
            background-color: transparent;
            color: rgba(255,255,255,0.7);
            border: none;
            padding: 0.8rem 1.5rem;
            font-size: 0.95rem;
        }
        #sidebar-wrapper .list-group-item:hover, 
        #sidebar-wrapper .list-group-item.active {
            background-color: rgba(255,255,255,0.1);
            color: #fff;
            border-left: 4px solid #0d6efd;
        }
        #wrapper.toggled #sidebar-wrapper {
            margin-left: 0;
        }
        #page-content-wrapper {
            width: 100%;
            transition: margin 0.25s ease-out;
        }
        #wrapper.toggled #page-content-wrapper {
            margin-left: 260px;
        }

        @media (min-width: 768px) {
            #sidebar-wrapper { margin-left: 0; }
            #page-content-wrapper { margin-left: 260px; }
            #wrapper.toggled #sidebar-wrapper { margin-left: -260px; }
            #wrapper.toggled #page-content-wrapper { margin-left: 0; }
        }
        
        /* Tema Khusus (Admin vs Guru) */
        .theme-admin .sidebar-heading span { color: #0d6efd; }
        .theme-guru .sidebar-heading span { color: #38bdf8; }
        .theme-guru #sidebar-wrapper .list-group-item.active { border-left-color: #38bdf8; }
    </style>
</head> 
<body class="<?= ($_SESSION['level'] == 'admin') ? 'theme-admin' : 'theme-guru' ?>"> 

<div class="d-flex" id="wrapper">
