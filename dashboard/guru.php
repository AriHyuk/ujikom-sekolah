<?php 
include "../auth/cek_session.php";
include "../config/koneksi.php";

// Validasi Level Guru
if($_SESSION['level'] != 'guru'){ 
    echo "<script>alert('Akses Ditolak!'); window.location='../auth/login.php';</script>";
    exit;
} 

$username = ucfirst($_SESSION['username']);
$nip = $_SESSION['nip'] ?? '-';

// Ambil statistik khusus untuk guru ini (Misal: jumlah matpel yang diampu & jumlah siswa yang diajar)
$total_siswa = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM siswa"))['total'];
$total_matpel = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM matpel WHERE nip='$nip'"))['total'];

$page_title = "Dashboard Guru - SIAKAD";
include "../layout/header.php";
include "../layout/sidebar.php";
include "../layout/navbar.php";
?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Selamat Datang, Bapak/Ibu <?= $username ?></h3>
            <p class="text-muted">Kelola nilai siswa dengan mudah dan cepat melalui panel ini.</p>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card stat-card h-100 p-3 bg-white">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-info bg-opacity-10 text-info me-3">
                        <i class="bi bi-journal-check"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold"><?= $total_matpel ?></h4>
                        <small class="text-muted">Matpel Diampu</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100 p-3 bg-white">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-success bg-opacity-10 text-success me-3">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold"><?= $total_siswa ?></h4>
                        <small class="text-muted">Total Siswa Diajar</small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card h-100 p-3 bg-white">
                <div class="d-flex align-items-center">
                    <div class="icon-box bg-primary bg-opacity-10 text-primary me-3">
                        <i class="bi bi-calendar-event"></i>
                    </div>
                    <div>
                        <h4 class="mb-0 fw-bold">Genap</h4>
                        <small class="text-muted">Semester</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
                <h5 class="fw-bold mb-4">Aksi Cepat Guru</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <a href="../nilai/index.php" class="text-decoration-none">
                            <div class="p-3 border rounded-3 d-flex align-items-center hover-bg-light">
                                <div class="icon-box bg-primary bg-opacity-10 text-primary me-3">
                                    <i class="bi bi-pencil-square"></i>
                                </div>
                                <div>
                                    <h6 class="text-dark fw-bold mb-1">Input Nilai Siswa</h6>
                                    <small class="text-muted">Lakukan penilaian harian, UTS, dan UAS</small>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6">
                        <a href="../laporan/index.php" class="text-decoration-none">
                            <div class="p-3 border rounded-3 d-flex align-items-center hover-bg-light">
                                <div class="icon-box bg-warning bg-opacity-10 text-warning me-3">
                                    <i class="bi bi-file-earmark-text"></i>
                                </div>
                                <div>
                                    <h6 class="text-dark fw-bold mb-1">Cetak Laporan</h6>
                                    <small class="text-muted">Download rekap nilai dalam format PDF/Excel</small>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php include "../layout/footer.php"; ?>