<?php 
include "../config/koneksi.php"; 
session_start();
if (!isset($_SESSION['username'])) {
    header("location:../auth/login.php");
    exit();
}
$level = $_SESSION['level'] ?? '';

// Logika Hapus (RBAC Protected)
if (isset($_GET['hapus']) && $level == 'admin') {
    $id = $_GET['hapus'];
    $stmt = mysqli_prepare($conn, "DELETE FROM kompetensi WHERE kd_kompetensi = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?pesan=hapus");
        exit;
    }
    mysqli_stmt_close($stmt);
}

// Mengambil statistik untuk header
$count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM kompetensi");
$total_data = mysqli_fetch_assoc($count_query)['total'];

$page_title = "Data Kompetensi - SIAKAD";
include "../layout/header.php";
include "../layout/sidebar.php";
include "../layout/navbar.php";
?> 
 
<div class="container-fluid px-4 py-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h3 class="fw-bold text-dark m-0">Data Kompetensi</h3>
            <p class="text-muted mt-1">Daftar program dan kompetensi keahlian (Total: <strong><?= $total_data ?></strong>)</p>
        </div>
        
        <?php if ($level == 'admin'): ?>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <a href="tambah.php" class="btn btn-primary rounded-3 px-4 shadow-sm fw-semibold">
                <i class="bi bi-plus-lg me-2"></i>Tambah Kompetensi
            </a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Alert Messages -->
    <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'hapus'): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            Data kompetensi telah berhasil dihapus dari pangkalan data.
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card main-card mb-4">
        <div class="card-body p-3">
            <div class="row g-3">
                <div class="col-md-5 position-relative">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" class="form-control search-box" placeholder="Cari kode atau nama kompetensi...">
                </div>
            </div>
        </div>
    </div>

    <div class="card main-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0"> 
                <thead> 
                    <tr> 
                        <th class="ps-4">No</th> 
                        <th>Kode</th> 
                        <th>Nama Kompetensi</th> 
                        <th>Program Keahlian</th> 
                        <?php if ($level == 'admin'): ?>
                        <th class="text-center">Aksi</th> 
                        <?php endif; ?>
                    </tr> 
                </thead> 
                <tbody> 
                <?php 
                $no = 1; 
                $query = mysqli_query($conn, "SELECT * FROM kompetensi ORDER BY kd_kompetensi ASC"); 
                while ($row = mysqli_fetch_assoc($query)) { 
                ?> 
                    <tr> 
                        <td class="ps-4 text-muted"><?= $no++ ?></td> 
                        <td><code class="fw-bold text-primary border rounded px-2 py-1 bg-light"><?= htmlspecialchars($row['kd_kompetensi']) ?></code></td> 
                        <td class="fw-semibold text-dark"><?= htmlspecialchars($row['nama_kompetensi']) ?></td> 
                        <td><span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-3 fw-semibold"><?= htmlspecialchars($row['prog_keahlian']) ?></span></td> 
                        
                        <?php if ($level == 'admin'): ?>
                        <td class="text-center"> 
                            <div class="d-flex justify-content-center gap-2">
                                <a href="edit.php?id=<?= $row['kd_kompetensi'] ?>" class="btn btn-action btn-light text-primary border-0" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a> 
                                <a href="?hapus=<?= $row['kd_kompetensi'] ?>" 
                                   onclick="return confirm('Hapus kompetensi <?= htmlspecialchars($row['nama_kompetensi']) ?>?')" 
                                   class="btn btn-action btn-light text-danger border-0" title="Hapus">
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
                <i class="bi bi-bookmark-x display-1 text-muted opacity-25"></i>
                <p class="text-muted mt-3">Belum ada data kompetensi yang diinput.</p>
            </div>
        <?php endif; ?>
    </div> 
</div> 

<?php include "../layout/footer.php"; ?>