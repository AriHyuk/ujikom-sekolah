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

include "../layout/header.php";
include "../layout/sidebar.php";
include "../layout/navbar.php";
?>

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

<?php include "../layout/footer.php"; ?>