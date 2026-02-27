<?php 
include '../config/koneksi.php';
session_start();
if (!isset($_SESSION['username'])) {
    header("location:../auth/login.php");
    exit();
}
$level = $_SESSION['level'] ?? '';

// Logika Hapus (RBAC Protected)
if (isset($_GET['hapus']) && $level == 'admin') {
    $nip = $_GET['hapus'];
    $stmt = mysqli_prepare($conn, "DELETE FROM guru WHERE nip = ?");
    mysqli_stmt_bind_param($stmt, "s", $nip);
    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?pesan=hapus");
        exit;
    }
    mysqli_stmt_close($stmt);
}

// Mengambil total guru untuk header
$count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM guru");
$count_data = mysqli_fetch_assoc($count_query);

$page_title = "Data Guru - SIAKAD";
include "../layout/header.php";
include "../layout/sidebar.php";
include "../layout/navbar.php";
?>

<div class="container-fluid px-4 py-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h3 class="fw-bold text-dark m-0">Daftar Tenaga Pengajar</h3>
            <p class="text-muted mt-1">Mengelola total <strong><?= $count_data['total']; ?></strong> guru terdaftar</p>
        </div>
        
        <?php if ($level == 'admin'): ?>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <a href="tambah.php" class="btn btn-primary btn-add shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Tambah Guru Baru
            </a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Alert Messages -->
    <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'hapus'): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            Data guru telah berhasil dihapus dari pangkalan data.
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card main-card mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-4 position-relative">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" class="form-control search-box" placeholder="Cari NIP atau Nama Guru...">
                </div>
                <div class="col-md-8 text-md-end mt-3 mt-md-0">
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill me-2">
                        <i class="bi bi-check-circle-fill me-1"></i> Sistem Sinkron
                    </span>
                    <button class="btn btn-light btn-sm rounded-3 border" onclick="window.location.reload()">
                        <i class="bi bi-arrow-clockwise"></i> Refresh
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="card main-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Profil</th>
                        <th>NIP</th>
                        <th>Informasi Guru</th>
                        <th class="text-center">L/P</th>
                        <th>Pendidikan</th>
                        <?php if ($level == 'admin'): ?>
                        <th class="text-center">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM guru ORDER BY nama_guru ASC");
                    while($d = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td class="ps-4">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-weight: 600;">
                                <?= strtoupper(substr($d['nama_guru'], 0, 1)); ?>
                            </div>
                        </td>
                        <td><span class="fw-bold text-primary border rounded px-2 py-1 bg-light"><?= htmlspecialchars($d['nip']); ?></span></td>
                        <td>
                            <div class="fw-bold text-dark"><?= htmlspecialchars($d['nama_guru']); ?></div>
                            <small class="text-muted"><i class="bi bi-whatsapp text-success me-1"></i><?= htmlspecialchars($d['no_hp']); ?></small>
                        </td>
                        <td class="text-center">
                            <span class="badge <?= $d['jenkel'] == 'L' ? 'bg-info' : 'bg-danger'; ?> bg-opacity-10 <?= $d['jenkel'] == 'L' ? 'text-info' : 'text-danger'; ?> px-3 py-2 rounded-3">
                                <?= $d['jenkel'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                            </span>
                        </td>
                        <td>
                            <div class="small fw-medium"><i class="bi bi-mortarboard-fill text-secondary me-1"></i><?= htmlspecialchars($d['pend_akhir']); ?></div>
                        </td>
                        
                        <?php if ($level == 'admin'): ?>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="edit.php?nip=<?= $d['nip']; ?>" class="btn btn-action btn-light text-primary border-0" title="Edit Data">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="?hapus=<?= $d['nip']; ?>" class="btn btn-action btn-light text-danger border-0" title="Hapus Data" onclick="return confirm('Apakah Anda yakin ingin menghapus data guru <?= htmlspecialchars($d['nama_guru']) ?>?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                        <?php endif; ?>
                        
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        <?php if(mysqli_num_rows($query) == 0): ?>
            <div class="text-center py-5">
                <i class="bi bi-folder2-open display-1 text-muted opacity-25"></i>
                <p class="text-muted mt-3">Belum ada data guru yang tersedia.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include "../layout/footer.php"; ?>