<?php 
include "../auth/cek_session.php";
include "../config/koneksi.php";

// Validasi Level Admin
if($_SESSION['level'] != 'admin'){ 
    echo "<script>alert('Akses Ditolak!'); window.location='../auth/login.php';</script>";
    exit;
} 

// --- LOGIKA DATA DASHBOARD ---
// Kita gunakan logika yang sama untuk mengambil data statistik
$total_guru = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM guru"))['total'];
$total_siswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM siswa"))['total'];
$total_matpel = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM matpel"))['total'];
$total_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users WHERE status='aktif'"))['total'];

$username = ucfirst($_SESSION['username']);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SIAKAD</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        #sidebar-wrapper {
            min-height: 100vh;
            width: 260px;
            margin-left: -260px;
            background: #0d2850; /* Dark Blue */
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
        
        /* Content Styling */
        #page-content-wrapper {
            width: 100%;
            transition: margin 0.25s ease-out;
        }
        #wrapper.toggled #page-content-wrapper {
            margin-left: 260px;
        }

        /* Navbar Styling */
        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        /* Cards */
        .stat-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.03);
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        /* Responsive Fix */
        @media (min-width: 768px) {
            #sidebar-wrapper { margin-left: 0; }
            #page-content-wrapper { margin-left: 260px; }
            #wrapper.toggled #sidebar-wrapper { margin-left: -260px; }
            #wrapper.toggled #page-content-wrapper { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="d-flex" id="wrapper">
    
    <div id="sidebar-wrapper">
        <div class="sidebar-heading text-center py-4">
            <i class="bi bi-mortarboard-fill me-2"></i>SIAKAD<span class="text-primary">.Pro</span>
        </div>
        <div class="list-group list-group-flush my-3">
            <a href="#" class="list-group-item list-group-item-action active">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            
            <small class="text-uppercase px-4 mt-4 mb-2 text-white-50" style="font-size: 0.75rem;">Master Data</small>
            <a href="../guru/index.php" class="list-group-item list-group-item-action">
                <i class="bi bi-person-badge me-2"></i> Data Guru
            </a>
            <a href="../siswa/index.php" class="list-group-item list-group-item-action">
                <i class="bi bi-people me-2"></i> Data Siswa
            </a>
            <a href="../matpel/index.php" class="list-group-item list-group-item-action">
                <i class="bi bi-book me-2"></i> Mata Pelajaran
            </a>
            <a href="../kompetensi/index.php" class="list-group-item list-group-item-action">
                <i class="bi bi-award me-2"></i> Kompetensi
            </a>
            
            <small class="text-uppercase px-4 mt-4 mb-2 text-white-50" style="font-size: 0.75rem;">Sistem</small>
            <a href="../user/index.php" class="list-group-item list-group-item-action">
                <i class="bi bi-shield-lock me-2"></i> Manajemen User
            </a>
            <a href="../auth/logout.php" class="list-group-item list-group-item-action text-danger mt-3">
                <i class="bi bi-box-arrow-left me-2"></i> Logout
            </a>
        </div>
    </div>

    <div id="page-content-wrapper">
        
        <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 px-4">
            <div class="d-flex align-items-center w-100 justify-content-between">
                <button class="btn btn-outline-primary btn-sm" id="menu-toggle">
                    <i class="bi bi-list"></i>
                </button>
                
                <div class="dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" id="profileDropdown" data-bs-toggle="dropdown">
                        <div class="text-end me-2 d-none d-sm-block">
                            <span class="d-block fw-bold small"><?= $username ?></span>
                            <span class="d-block small text-muted">Administrator</span>
                        </div>
                        <img src="https://ui-avatars.com/api/?name=<?= $username ?>&background=0d6efd&color=fff" class="rounded-circle" width="40" height="40">
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li><a class="dropdown-item" href="#">Profil Saya</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="../auth/logout.php">Logout</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container-fluid px-4 py-4">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="fw-bold text-dark">Ringkasan Sistem</h3>
                    <p class="text-muted">Pantau aktivitas akademik sekolah hari ini.</p>
                </div>
                <button class="btn btn-primary btn-sm shadow-sm">
                    <i class="bi bi-download me-2"></i> Download Laporan
                </button>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-3">
                    <div class="card stat-card h-100 p-3 bg-white">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-primary bg-opacity-10 text-primary me-3">
                                <i class="bi bi-person-video3"></i>
                            </div>
                            <div>
                                <h4 class="mb-0 fw-bold"><?= $total_guru ?></h4>
                                <small class="text-muted">Total Guru</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card h-100 p-3 bg-white">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-success bg-opacity-10 text-success me-3">
                                <i class="bi bi-people-fill"></i>
                            </div>
                            <div>
                                <h4 class="mb-0 fw-bold"><?= $total_siswa ?></h4>
                                <small class="text-muted">Total Siswa</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card h-100 p-3 bg-white">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-warning bg-opacity-10 text-warning me-3">
                                <i class="bi bi-journal-bookmark-fill"></i>
                            </div>
                            <div>
                                <h4 class="mb-0 fw-bold"><?= $total_matpel ?></h4>
                                <small class="text-muted">Mata Pelajaran</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card h-100 p-3 bg-white">
                        <div class="d-flex align-items-center">
                            <div class="icon-box bg-danger bg-opacity-10 text-danger me-3">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <div>
                                <h4 class="mb-0 fw-bold"><?= $total_user ?></h4>
                                <small class="text-muted">User Aktif</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="fw-bold mb-0">Akses Cepat Admin</h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <a href="../siswa/index.php" class="text-decoration-none">
                                        <div class="p-3 border rounded-3 d-flex align-items-center hover-bg-light">
                                            <div class="icon-box bg-info bg-opacity-10 text-info me-3">
                                                <i class="bi bi-person-plus-fill"></i>
                                            </div>
                                            <div>
                                                <h6 class="text-dark fw-bold mb-1">Tambah Siswa Baru</h6>
                                                <small class="text-muted">Input data siswa tahun ajaran baru</small>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <a href="../guru/index.php" class="text-decoration-none">
                                        <div class="p-3 border rounded-3 d-flex align-items-center hover-bg-light">
                                            <div class="icon-box bg-primary bg-opacity-10 text-primary me-3">
                                                <i class="bi bi-person-badge-fill"></i>
                                            </div>
                                            <div>
                                                <h6 class="text-dark fw-bold mb-1">Kelola Data Guru</h6>
                                                <small class="text-muted">Update data pengajar sekolah</small>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <a href="../nilai/index.php" class="text-decoration-none">
                                        <div class="p-3 border rounded-3 d-flex align-items-center hover-bg-light">
                                            <div class="icon-box bg-success bg-opacity-10 text-success me-3">
                                                <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                                            </div>
                                            <div>
                                                <h6 class="text-dark fw-bold mb-1">Rekap Nilai</h6>
                                                <small class="text-muted">Pantau input nilai dari guru</small>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="col-md-6">
                                    <a href="../user/index.php" class="text-decoration-none">
                                        <div class="p-3 border rounded-3 d-flex align-items-center hover-bg-light">
                                            <div class="icon-box bg-secondary bg-opacity-10 text-secondary me-3">
                                                <i class="bi bi-gear-fill"></i>
                                            </div>
                                            <div>
                                                <h6 class="text-dark fw-bold mb-1">Konfigurasi Sistem</h6>
                                                <small class="text-muted">Atur hak akses pengguna</small>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card border-0 shadow-sm rounded-4 bg-primary text-white p-4 h-100">
                        <h4 class="fw-bold mb-3">Informasi Sistem</h4>
                        <p class="mb-4 opacity-75">Versi aplikasi saat ini adalah v2.0. Pastikan melakukan backup data secara berkala untuk keamanan data.</p>
                        <div class="mt-auto">
                            <small class="text-uppercase opacity-50">Tahun Ajaran</small>
                            <h5 class="fw-bold">2025/2026 (Genap)</h5>
                            <hr class="border-white opacity-25">
                            <small class="text-uppercase opacity-50">Status Server</small>
                            <h5 class="fw-bold"><i class="bi bi-circle-fill text-success small me-2"></i>Online Stable</h5>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    var el = document.getElementById("wrapper");
    var toggleButton = document.getElementById("menu-toggle");

    toggleButton.onclick = function () {
        el.classList.toggle("toggled");
    };
</script>

</body>
</html>