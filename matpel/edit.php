<?php 
include '../auth/cek_admin.php';
include "../config/koneksi.php"; 

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}
$id = $_GET['id'];

$stmt_select = mysqli_prepare($conn, "SELECT * FROM matpel WHERE kd_matpel = ?");
mysqli_stmt_bind_param($stmt_select, "s", $id);
mysqli_stmt_execute($stmt_select);
$result = mysqli_stmt_get_result($stmt_select);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt_select);

if (!$data) {
    header("Location: index.php");
    exit;
}
?> 
<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8">
    <title>Edit Mata Pelajaran - SIAKAD</title> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f0f2f5; }
        .card-form { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .form-label { font-weight: 600; color: #4b5563; font-size: 0.9rem; }
        .form-control, .form-select { border-radius: 10px; padding: 0.6rem 1rem; border: 1px solid #e5e7eb; }
        .form-control:focus { border-color: #0d6efd; box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.1); }
        .btn-update { border-radius: 12px; padding: 0.7rem 2rem; font-weight: 600; transition: 0.3s; }
    </style>
</head> 
<body> 
<div class="container py-5"> 
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="d-flex align-items-center mb-4">
                <a href="index.php" class="btn btn-white bg-white shadow-sm rounded-circle me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-arrow-left text-dark"></i>
                </a>
                <h3 class="fw-bold m-0">Perbarui Mata Pelajaran</h3> 
            </div>

            <div class="card card-form">
                <div class="card-body p-5">
                    <form method="post"> 
                        <div class="row g-3">
                            <div class="col-md-12">
                                <label class="form-label">Kode Mata Pelajaran</label> 
                                <input type="text" class="form-control bg-light" value="<?= $data['kd_matpel'] ?>" readonly> 
                                <small class="text-muted">Kode unik tidak dapat diubah.</small>
                            </div> 

                            <div class="col-md-12">
                                <label class="form-label">Nama Mata Pelajaran</label> 
                                <input type="text" name="nama_matpel" value="<?= $data['nama_matpel'] ?>" class="form-control" required> 
                            </div> 

                            <div class="col-md-6">
                                <label class="form-label">Jumlah Jam (JP)</label> 
                                <div class="input-group">
                                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-clock"></i></span>
                                    <input type="number" name="jumlah_jam" value="<?= $data['jumlah_jam'] ?>" class="form-control border-start-0"> 
                                </div>
                            </div> 

                            <div class="col-md-6">
                                <label class="form-label">Tingkat/Kelas</label> 
                                <select name="tingkat" class="form-select">
                                    <option value="10" <?= $data['tingkat'] == '10' ? 'selected' : '' ?>>Kelas 10</option>
                                    <option value="11" <?= $data['tingkat'] == '11' ? 'selected' : '' ?>>Kelas 11</option>
                                    <option value="12" <?= $data['tingkat'] == '12' ? 'selected' : '' ?>>Kelas 12</option>
                                </select>
                            </div> 

                            <div class="col-md-12 mt-4">
                                <h6 class="fw-bold border-bottom pb-2 mb-3">Relasi Data</h6>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label">Kompetensi Keahlian</label> 
                                <select name="kd_kompetensi" class="form-select" required> 
                                    <?php 
                                    $q_komp = mysqli_query($conn, "SELECT * FROM kompetensi"); 
                                    while ($k = mysqli_fetch_assoc($q_komp)) { 
                                        $sel = ($k['kd_kompetensi'] == $data['kd_kompetensi']) ? "selected" : ""; 
                                        echo "<option value='$k[kd_kompetensi]' $sel>$k[nama_kompetensi]</option>"; 
                                    } 
                                    ?> 
                                </select>
                            </div> 

                            <div class="col-md-12">
                                <label class="form-label">Guru Pengampu</label> 
                                <select name="nip" class="form-select" required> 
                                    <?php 
                                    $q_guru = mysqli_query($conn, "SELECT * FROM guru"); 
                                    while ($g = mysqli_fetch_assoc($q_guru)) { 
                                        $sel = ($g['nip'] == $data['nip']) ? "selected" : ""; 
                                        echo "<option value='$g[nip]' $sel>$g[nama_guru]</option>"; 
                                    } 
                                    ?> 
                                </select>
                            </div>

                            <div class="col-md-12 mt-4">
                                <button name="update" class="btn btn-primary btn-update shadow-sm w-100 mb-2">Simpan Perubahan</button> 
                                <a href="index.php" class="btn btn-outline-secondary w-100" style="border-radius:12px;">Batal</a> 
                            </div>
                        </div>
                    </form> 
                </div>
            </div>
        </div>
    </div>
</div> 

<?php 
if (isset($_POST['update'])) { 
    $nama = $_POST['nama_matpel'];
    $jam = $_POST['jumlah_jam'];
    $tingkat = $_POST['tingkat'];
    $komp = $_POST['kd_kompetensi'];
    $nip = $_POST['nip'];

    $stmt_update = mysqli_prepare($conn, "UPDATE matpel SET nama_matpel=?, jumlah_jam=?, tingkat=?, kd_kompetensi=?, nip=? WHERE kd_matpel=?");
    mysqli_stmt_bind_param($stmt_update, "sissss", $nama, $jam, $tingkat, $komp, $nip, $id);
    
    if(mysqli_stmt_execute($stmt_update)){
        echo "<script>alert('Berhasil diperbarui!');location='index.php';</script>"; 
    } else {
        echo "<script>alert('Gagal memperbarui data!');</script>"; 
    }
    mysqli_stmt_close($stmt_update);
} 
?> 
</body> 
</html>