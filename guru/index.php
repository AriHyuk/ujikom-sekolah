<?php 
include '../config/koneksi.php';

// Logika Hapus (Ditaruh di sini agar satu file)
if (isset($_GET['hapus'])) {
    $nip = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM guru WHERE nip='$nip'");
    header("Location: index.php"); 
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Guru</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between">
            <h5 class="mb-0">Data Guru</h5>
            <a href="tambah.php" class="btn btn-light btn-sm">+ Tambah Guru</a>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>NIP</th>
                        <th>Nama Guru</th>
                        <th>L/P</th>
                        <th>No. HP</th>
                        <th>Pendidikan Terakhir</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM guru");
                    while($d = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td><?php echo $d['nip']; ?></td>
                        <td><?php echo $d['nama_guru']; ?></td>
                        <td><?php echo $d['jenkel']; ?></td>
                        <td><?php echo $d['no_hp']; ?></td>
                        <td><?php echo $d['pend_akhir']; ?></td>
                        <td class="text-center">
                            <a href="edit.php?nip=<?php echo $d['nip']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="?hapus=<?php echo $d['nip']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>