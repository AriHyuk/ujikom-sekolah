<?php 
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nis = $_POST['nis'];
    $nama = $_POST['nama_siswa'];
    $tempat = $_POST['tempat_lahir'];
    $tgl = $_POST['tgl_lahir'];
    $alamat = $_POST['alamat'];
    $telp = $_POST['no_telepon'];
    $kd_komp = $_POST['kd_kompetensi'];

    $q = "INSERT INTO siswa VALUES ('$nis', '$nama', '$tempat', '$tgl', '$alamat', '$telp', '$kd_komp')";
    if(mysqli_query($conn, $q)) header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 700px;">
        <div class="card-header bg-primary text-white"><h5>Form Tambah Siswa</h5></div>
        <div class="card-body">
            <form action="" method="POST">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">NIS</label>
                        <input type="text" name="nis" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama_siswa" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kompetensi Keahlian (Jurusan)</label>
                    <select name="kd_kompetensi" class="form-select" required>
                        <option value="">-- Pilih Jurusan --</option>
                        <?php 
                        $komp = mysqli_query($conn, "SELECT * FROM kompetensi");
                        while($k = mysqli_fetch_array($komp)){
                            echo "<option value='".$k['kd_kompetensi']."'>".$k['nama_kompetensi']."</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tgl Lahir</label>
                        <input type="date" name="tgl_lahir" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="no_telepon" class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2"></textarea>
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan Siswa</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>