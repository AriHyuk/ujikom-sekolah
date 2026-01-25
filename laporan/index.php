<?php 
include "../auth/cek_session.php"; 
include "../config/koneksi.php";

// Ambil data Kompetensi untuk dropdown Siswa
$kompetensi = mysqli_query($conn, "SELECT * FROM kompetensi");

// Ambil data Matpel untuk dropdown Nilai
$matpel = mysqli_query($conn, "SELECT * FROM matpel");
?> 
<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8">
    <title>Pusat Laporan - SIAKAD</title> 
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head> 
<body class="bg-light"> 

    <nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="../dashboard/guru.php">
                <i class="bi bi-arrow-left me-2"></i> Kembali
            </a>
            <span class="navbar-text text-white fw-bold">Cetak Laporan</span>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            
            <div class="col-md-5 mb-4">
                <div class="card shadow border-0">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-primary mb-3"><i class="bi bi-people-fill me-2"></i>Laporan Data Siswa</h5>
                        <form action="cetak_siswa.php" method="get" target="_blank">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Kompetensi Keahlian</label>
                                <select name="kd_kompetensi" class="form-select" required>
                                    <option value="">-- Pilih Jurusan --</option>
                                    <?php while($k = mysqli_fetch_assoc($kompetensi)) { ?>
                                        <option value="<?= $k['kd_kompetensi'] ?>">
                                            <?= $k['nama_kompetensi'] ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">Judul Tahun (Untuk Kop Surat)</label>
                                <input type="text" name="tahun_kop" class="form-control" value="2025/2026" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-printer me-2"></i> Cetak Siswa
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-5 mb-4">
                <div class="card shadow border-0">
                    <div class="card-body p-4">
                        <h5 class="fw-bold text-success mb-3"><i class="bi bi-journal-check me-2"></i>Laporan Nilai (Leger)</h5>
                        <form action="cetak_nilai.php" method="get" target="_blank">
                            
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Mata Pelajaran</label>
                                <select name="kd_matpel" class="form-select" required>
                                    <option value="">-- Pilih Matpel --</option>
                                    <?php 
                                    // Reset pointer matpel biar bisa diloop lagi kalau perlu, atau query ulang di atas aman
                                    mysqli_data_seek($matpel, 0); 
                                    while($m = mysqli_fetch_assoc($matpel)) { 
                                    ?>
                                        <option value="<?= $m['kd_matpel'] ?>"><?= $m['nama_matpel'] ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label fw-bold small">Semester</label>
                                    <select name="semester" class="form-select">
                                        <option value="Ganjil">Ganjil</option>
                                        <option value="Genap">Genap</option>
                                    </select>
                                </div>
                                <div class="col-6 mb-3">
                                    <label class="form-label fw-bold small">Tapel</label>
                                    <input type="text" name="tapel" class="form-control" value="2025/2026" placeholder="Cth: 2025/2026">
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-printer me-2"></i> Cetak Nilai
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
</body> 
</html>