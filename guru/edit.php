<?php 
include '../config/koneksi.php';
$id_nip = $_GET['nip'];

// Ambil data lama
$res = mysqli_query($conn, "SELECT * FROM guru WHERE nip='$id_nip'");
$d = mysqli_fetch_array($res);

// Logika Update
if (isset($_POST['update'])) {
    $nama = $_POST['nama_guru'];
    $hp = $_POST['no_hp'];
    $pend = $_POST['pend_akhir'];
    
    $upd = mysqli_query($conn, "UPDATE guru SET nama_guru='$nama', no_hp='$hp', pend_akhir='$pend' WHERE nip='$id_nip'");
    if($upd) header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Guru</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card mx-auto" style="max-width: 600px;">
        <div class="card-header bg-warning"><h5>Edit Data Guru</h5></div>
        <div class="card-body">
            <form action="" method="POST">
                <div class="mb-3">
                    <label>NIP (Tidak bisa diubah)</label>
                    <input type="text" class="form-control bg-light" value="<?php echo $d['nip']; ?>" readonly>
                </div>
                <div class="mb-3">
                    <label>Nama Guru</label>
                    <input type="text" name="nama_guru" class="form-control" value="<?php echo $d['nama_guru']; ?>" required>
                </div>
                <div class="mb-3">
                    <label>No. HP</label>
                    <input type="text" name="no_hp" class="form-control" value="<?php echo $d['no_hp']; ?>">
                </div>
                <div class="mb-3">
                    <label>Pendidikan Akhir</label>
                    <input type="text" name="pend_akhir" class="form-control" value="<?php echo $d['pend_akhir']; ?>">
                </div>
                <div class="d-flex justify-content-between">
                    <a href="index.php" class="btn btn-secondary">Batal</a>
                    <button type="submit" name="update" class="btn btn-warning">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>