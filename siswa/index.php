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
    $nis = $_GET['hapus'];
    $stmt = mysqli_prepare($conn, "DELETE FROM siswa WHERE nis = ?");
    mysqli_stmt_bind_param($stmt, "s", $nis);
    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?pesan=hapus");
        exit;
    }
    mysqli_stmt_close($stmt);
}

// Hitung total siswa untuk informasi di header
$total_siswa_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM siswa");
$total_siswa = mysqli_fetch_assoc($total_siswa_query)['total'];

$page_title = "Data Siswa - SIAKAD";
include "../layout/header.php";
include "../layout/sidebar.php";
include "../layout/navbar.php";
?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark">Data Siswa</h3>
            <p class="text-muted">Kelola informasi seluruh siswa yang terdaftar di sekolah.</p>
        </div>
        
        <?php if ($level == 'admin'): ?>
        <div>
            <a href="tambah.php" class="btn btn-primary shadow-sm">
                <i class="bi bi-plus-circle me-2"></i>Tambah Siswa
            </a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Alert Messages -->
    <!-- (Ditangani oleh Toastr di footer.php) -->

    <!-- Main Table Card -->
    <!-- Custom Search box is removed because DataTables provides search out of the box -->

    <div class="card main-card overflow-hidden">
        <div class="card-body p-4"> <!-- Added padding for DataTables wrapper -->
            <div class="table-responsive">
                <table class="table table-hover datatable w-100">
                <thead>
                    <tr>
                        <th class="ps-4">NIS</th>
                        <th>Biodata Siswa</th>
                        <th>Kompetensi Keahlian</th>
                        <th>No. Telepon</th>
                        <?php if ($level == 'admin'): ?>
                        <th class="text-center">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT siswa.*, kompetensi.nama_kompetensi 
                            FROM siswa 
                            LEFT JOIN kompetensi ON siswa.kd_kompetensi = kompetensi.kd_kompetensi
                            ORDER BY nis ASC";
                    $query = mysqli_query($conn, $sql);
                    while($d = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td class="ps-4">
                            <code class="fw-bold text-primary"><?php echo $d['nis']; ?></code>
                        </td>
                        <td>
                            <div class="fw-bold text-dark mb-0"><?php echo htmlspecialchars($d['nama_siswa']); ?></div>
                            <small class="text-muted">Alamat: <?php echo htmlspecialchars($d['alamat']); ?></small>
                        </td>
                        <td>
                            <span class="badge bg-info bg-opacity-10 text-info fw-semibold px-3 py-2 rounded-3">
                                <i class="bi bi-mortarboard me-1"></i>
                                <?php echo htmlspecialchars($d['nama_kompetensi'] ?? 'Belum Ditentukan'); ?>
                            </span>
                        </td>
                        <td>
                            <a href="https://wa.me/<?php echo $d['no_telepon']; ?>" target="_blank" class="text-decoration-none text-muted small">
                                <i class="bi bi-whatsapp text-success me-1"></i>
                                <?php echo htmlspecialchars($d['no_telepon']); ?>
                            </a>
                        </td>
                        
                        <?php if ($level == 'admin'): ?>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="edit.php?nis=<?php echo $d['nis']; ?>" class="btn btn-action btn-light text-primary border-0" title="Ubah Data">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="?hapus=<?php echo $d['nis']; ?>" class="btn btn-action btn-light text-danger border-0 btn-delete" title="Hapus Data">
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
                <i class="bi bi-person-x display-1 text-muted opacity-25"></i>
                <p class="text-muted mt-3">Belum ada data siswa yang tersimpan.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include "../layout/footer.php"; ?>