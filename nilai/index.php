<?php 
include '../config/koneksi.php';

// LOGIKA HAPUS
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    if (mysqli_query($conn, "DELETE FROM nilai WHERE kd_nilai='$id'")) {
        header("Location: index.php?pesan=hapus");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <title>Data Nilai - Sistem Sekolah</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'hapus'): ?>
        <div class="alert alert-success alert-dismissible fade show">Data berhasil dihapus!</div>
    <?php endif; ?>

    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Nilai Siswa</h5>
            <a href="tambah.php" class="btn btn-light btn-sm fw-bold">＋ Input Nilai Baru</a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Nama Siswa</th>
                            <th>Mata Pelajaran</th>
                            <th class="text-center">Pengetahuan</th>
                            <th class="text-center">Keterampilan</th>
                            <th>Semester</th>
                            <th>Tapel</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT nilai.*, siswa.nama_siswa, matpel.nama_matpel 
                                FROM nilai 
                                JOIN siswa ON nilai.nis = siswa.nis 
                                JOIN matpel ON nilai.kd_matpel = matpel.kd_matpel 
                                ORDER BY kd_nilai DESC";
                        $query = mysqli_query($conn, $sql);
                        while($d = mysqli_fetch_array($query)){
                        ?>
                        <tr>
                            <td><strong><?php echo $d['nama_siswa']; ?></strong></td>
                            <td><?php echo $d['nama_matpel']; ?></td>
                            <td class="text-center"><span class="badge bg-primary"><?php echo $d['nilai_p']; ?></span></td>
                            <td class="text-center"><span class="badge bg-success"><?php echo $d['nilai_k']; ?></span></td>
                            <td><?php echo $d['semester']; ?></td>
                            <td><code><?php echo $d['tapel']; ?></code></td>
                            <td class="text-center">
                                <a href="edit.php?kd_nilai=<?php echo $d['kd_nilai']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="?hapus=<?php echo $d['kd_nilai']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus nilai ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>