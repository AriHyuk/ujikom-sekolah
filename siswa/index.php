<?php 
include '../config/koneksi.php';

// Logika Hapus
if (isset($_GET['hapus'])) {
    $nis = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM siswa WHERE nis='$nis'");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-dark text-white d-flex justify-content-between">
            <h5 class="mb-0">Daftar Siswa</h5>
            <a href="tambah.php" class="btn btn-primary btn-sm">+ Tambah Siswa</a>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped table-hover mb-0">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kompetensi (Jurusan)</th>
                        <th>No. Telepon</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Join ke tabel kompetensi untuk ambil nama jurusannya
                    $sql = "SELECT siswa.*, kompetensi.nama_kompetensi 
                            FROM siswa 
                            LEFT JOIN kompetensi ON siswa.kd_kompetensi = kompetensi.kd_kompetensi";
                    $query = mysqli_query($conn, $sql);
                    while($d = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td><?php echo $d['nis']; ?></td>
                        <td><?php echo $d['nama_siswa']; ?></td>
                        <td><span class="badge bg-info text-dark"><?php echo $d['nama_kompetensi']; ?></span></td>
                        <td><?php echo $d['no_telepon']; ?></td>
                        <td class="text-center">
                            <a href="edit.php?nis=<?php echo $d['nis']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="?hapus=<?php echo $d['nis']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus siswa ini?')">Hapus</a>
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