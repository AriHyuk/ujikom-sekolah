<?php 
include '../auth/cek_admin.php';
include "../config/koneksi.php"; 
?> 
<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8">
    <title>Tambah Mata Pelajaran - SIAKAD</title> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f0f2f5; }
        .card-form { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .form-label { font-weight: 600; color: #4b5563; font-size: 0.85rem; }
        .form-control, .form-select { border-radius: 12px; padding: 0.7rem 1.2rem; border: 1px solid #e5e7eb; }
        .btn-save { border-radius: 12px; padding: 0.7rem; font-weight: 600; background-color: #0d6efd; border: none; transition: 0.3s; }
        .btn-save:hover { background-color: #0b5ed7; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(13,110,253,0.3); }
    </style>
</head> 
<body> 
<div class="container py-5"> 
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="text-center mb-4">
                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                    <i class="bi bi-journal-plus fs-3"></i>
                </div>
                <h3 class="fw-bold">Mata Pelajaran Baru</h3>
                <p class="text-muted">Lengkapi detail kurikulum untuk mata pelajaran baru.</p>
            </div>

            <div class="card card-form">
                <div class="card-body p-4 p-md-5">
                    <form method="post"> 
                        <div class="mb-3">
                            <label class="form-label text-uppercase">Kode Matpel</label>
                            <input name="kd_matpel" class="form-control" placeholder="Contoh: MP001" required> 
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-uppercase">Nama Mata Pelajaran</label>
                            <input name="nama_matpel" class="form-control" placeholder="Masukkan nama lengkap mata pelajaran" required> 
                        </div>

                        <div class="row mb-3">
                            <div class="col-6">
                                <label class="form-label text-uppercase">Jumlah Jam</label>
                                <input name="jumlah_jam" type="number" class="form-control" placeholder="0"> 
                            </div>
                            <div class="col-6">
                                <label class="form-label text-uppercase">Tingkat</label>
                                <select name="tingkat" class="form-select">
                                    <option value="10">Kelas 10</option>
                                    <option value="11">Kelas 11</option>
                                    <option value="12">Kelas 12</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3"> 
                            <label class="form-label text-uppercase">Kompetensi Keahlian</label>
                            <select name="kd_kompetensi" class="form-select" required> 
                                <option value="" hidden>Pilih Jurusan...</option> 
                                <?php 
                                $q = mysqli_query($conn,"SELECT * FROM kompetensi"); 
                                while($k=mysqli_fetch_assoc($q)){ 
                                    echo "<option value='".$k['kd_kompetensi']."'>".$k['nama_kompetensi']."</option>";
                                } 
                                ?> 
                            </select> 
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-uppercase">Guru Pengampu</label>
                            <select name="nip" class="form-select" required>
                                <option value="" hidden>Pilih Tenaga Pengajar...</option>
                                <?php
                                $ambil_guru = mysqli_query($conn, "SELECT * FROM guru");
                                while($g = mysqli_fetch_array($ambil_guru)){
                                    echo "<option value='".$g['nip']."'>".$g['nama_guru']."</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button name="simpan" class="btn btn-primary btn-save text-white shadow-sm">
                                <i class="bi bi-check2-circle me-2"></i>Simpan Data
                            </button> 
                            <a href="index.php" class="btn btn-light" style="border-radius:12px; padding:0.7rem;">Kembali</a> 
                        </div>
                    </form> 
                </div>
            </div>
        </div>
    </div>
</div> 
 
<?php 
if(isset($_POST['simpan'])){ 
    $kd = $_POST['kd_matpel'];
    $nama = $_POST['nama_matpel'];
    $jam = $_POST['jumlah_jam'];
    $tingkat = $_POST['tingkat'];
    $komp = $_POST['kd_kompetensi'];
    $nip = $_POST['nip'];

    $stmt = mysqli_prepare($conn, "INSERT INTO matpel (kd_matpel, nama_matpel, jumlah_jam, tingkat, kd_kompetensi, nip) VALUES (?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssisss", $kd, $nama, $jam, $tingkat, $komp, $nip);
    
    if(mysqli_stmt_execute($stmt)){
        echo "<script>alert('Data mata pelajaran berhasil disimpan!');location='index.php';</script>"; 
    } else {
        echo "<script>alert('Gagal menyimpan data mata pelajaran!');</script>"; 
    }
    mysqli_stmt_close($stmt);
} 
?> 
</body> 
</html>