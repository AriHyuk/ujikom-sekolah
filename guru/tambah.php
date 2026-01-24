<?php 
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nip = $_POST['nip'];
    $nama = $_POST['nama_guru'];
    $tempat = $_POST['tempat_lahir'];
    $tgl = $_POST['tgl_lahir'];
    $jk = $_POST['jenkel'];
    $alamat = $_POST['alamat'];
    $hp = $_POST['no_hp'];
    $pend = $_POST['pend_akhir'];

    $input = mysqli_query($conn, "INSERT INTO guru VALUES ('$nip', '$nama', '$tempat', '$tgl', '$jk', '$alamat', '$hp', '$pend')");
    if($input) header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Guru</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 600px;">
        <div class="card-header bg-success text-white"><h5>Tambah Data Guru</h5></div>
        <div class="card-body">
            <form action="" method="POST">
                <div class="mb-3">
                    <label>NIP</label>
                    <input type="text" name="nip" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Nama Guru</label>
                    <input type="text" name="nama_guru" class="form-control" required>
                </div>
                <div class="row mb-3">
                    <div class="col"><label>Gender</label>
                        <select name="jenkel" class="form-select">
                            <option value="L">Laki-laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="col"><label>No. HP</label>
                        <input type="text" name="no_hp" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label>Pendidikan Terakhir</label>
                    <input type="text" name="pend_akhir" class="form-control">
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Kembali</a>
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>