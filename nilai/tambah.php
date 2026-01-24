<?php 
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nis        = mysqli_real_escape_string($conn, $_POST['nis']);
    $kd_matpel  = mysqli_real_escape_string($conn, $_POST['kd_matpel']);
    $nilai_p    = $_POST['nilai_p'];
    $nilai_k    = $_POST['nilai_k'];
    $semester   = $_POST['semester'];
    $tapel      = mysqli_real_escape_string($conn, $_POST['tapel']);

    // Validasi Range Nilai
    if ($nilai_p > 100 || $nilai_k > 100) {
        $error = "Nilai tidak boleh lebih dari 100!";
    } else {
        $q = "INSERT INTO nilai (nis, kd_matpel, nilai_p, nilai_k, semester, tapel) 
              VALUES ('$nis', '$kd_matpel', '$nilai_p', '$nilai_k', '$semester', '$tapel')";
        if(mysqli_query($conn, $q)) header("Location: index.php");
        else $error = "Gagal Simpan: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Nilai</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto shadow" style="max-width: 700px;">
        <div class="card-header bg-success text-white"><h5>Form Input Nilai Siswa</h5></div>
        <div class="card-body">
            <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
            
            <form action="" method="POST">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Siswa</label>
                        <select name="nis" class="form-select" required>
                            <option value="">-- Pilih Siswa --</option>
                            <?php 
                            $s = mysqli_query($conn, "SELECT * FROM siswa");
                            while($rs = mysqli_fetch_array($s)) echo "<option value='".$rs['nis']."'>".$rs['nama_siswa']."</option>";
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Mata Pelajaran</label>
                        <select name="kd_matpel" class="form-select" required>
                            <option value="">-- Pilih Matpel --</option>
                            <?php 
                            $m = mysqli_query($conn, "SELECT * FROM matpel");
                            while($rm = mysqli_fetch_array($m)) echo "<option value='".$rm['kd_matpel']."'>".$rm['nama_matpel']."</option>";
                            ?>
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nilai Pengetahuan</label>
                        <input type="number" step="0.01" name="nilai_p" class="form-control" placeholder="0.00" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nilai Keterampilan</label>
                        <input type="number" step="0.01" name="nilai_k" class="form-control" placeholder="0.00" required>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Semester</label>
                        <select name="semester" class="form-select">
                            <option value="Ganjil">Ganjil</option>
                            <option value="Genap">Genap</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tahun Pelajaran (Tapel)</label>
                        <input type="text" name="tapel" class="form-control" placeholder="Contoh: 2024/2025" required>
                    </div>
                </div>
                <div class="d-flex justify-content-between border-top pt-3">
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                    <button type="submit" name="simpan" class="btn btn-success px-4">Simpan Nilai</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>