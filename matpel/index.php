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
    $stmt = mysqli_prepare($conn, "DELETE FROM matpel WHERE kd_matpel = ?");
    mysqli_stmt_bind_param($stmt, "s", $id);
    if (mysqli_stmt_execute($stmt)) {
        header("Location: index.php?pesan=hapus");
        exit;
    }
    mysqli_stmt_close($stmt);
}

// Mengambil statistik untuk ringkasan di header
$count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM matpel");
$total_matpel = mysqli_fetch_assoc($count_query)['total'];

$page_title = "Data Mata Pelajaran - SIAKAD";
include "../layout/header.php";
include "../layout/sidebar.php";
include "../layout/navbar.php";
?> 
 
<div class="container-fluid px-4 py-4">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h3 class="fw-bold text-dark m-0">Kurikulum Mata Pelajaran</h3>
            <p class="text-muted mt-1">Total beban ajar: <strong><?= $total_matpel ?></strong> mata pelajaran terdaftar.</p>
        </div>
        
        <?php if ($level == 'admin'): ?>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <a href="tambah.php" class="btn btn-primary rounded-3 px-4 shadow-sm fw-semibold">
                <i class="bi bi-plus-lg me-2"></i>Tambah Matpel
            </a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Alert Messages -->
    <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'hapus'): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            Data mata pelajaran telah berhasil dihapus dari pangkalan data.
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card main-card mb-4">
        <div class="card-body p-3">
            <div class="row g-3">
                <div class="col-md-5 position-relative">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" class="form-control search-box" placeholder="Cari nama matpel atau guru pengampu...">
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
                        <th>Mata Pelajaran</th> 
                        <th class="text-center">Jam</th> 
                        <th class="text-center">Tingkat</th> 
                        <th>Kompetensi & Guru</th> 
                        <?php if ($level == 'admin'): ?>
                        <th class="text-center">Aksi</th> 
                        <?php endif; ?>
                    </tr> 
                </thead> 
                <tbody> 
                <?php 
                $no=1; 
                $q = mysqli_query($conn," 
                    SELECT m.*, k.nama_kompetensi, g.nama_guru 
                    FROM matpel m 
                    JOIN kompetensi k ON m.kd_kompetensi=k.kd_kompetensi 
                    JOIN guru g ON m.nip=g.nip
                    ORDER BY m.tingkat ASC, m.nama_matpel ASC
                "); 
                while($d=mysqli_fetch_assoc($q)){ 
                ?> 
                <tr> 
                    <td class="ps-4 text-muted"><?= $no++ ?></td> 
                    <td><code class="fw-bold text-primary border bg-light px-2 py-1 rounded"><?= htmlspecialchars($d['kd_matpel']) ?></code></td> 
                    <td>
                        <div class="fw-bold text-dark"><?= htmlspecialchars($d['nama_matpel']) ?></div>
                    </td> 
                    <td class="text-center">
                        <span class="badge bg-light text-dark border"><i class="bi bi-clock me-1 text-muted"></i><?= htmlspecialchars($d['jumlah_jam']) ?> Jam</span>
                    </td> 
                    <td class="text-center">
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary px-3">Kelas <?= htmlspecialchars($d['tingkat']) ?></span>
                    </td> 
                    <td>
                        <div class="mb-1">
                            <span class="badge bg-info bg-opacity-10 text-info px-2 py-1 rounded-3">
                                <i class="bi bi-mortarboard me-1"></i><?= htmlspecialchars($d['nama_kompetensi']) ?>
                            </span>
                        </div>
                        <div>
                            <span class="badge bg-success bg-opacity-10 text-success border-success border border-opacity-25 px-2 py-1 rounded-3 small">
                                <i class="bi bi-person-check me-1"></i><?= htmlspecialchars($d['nama_guru']) ?>
                            </span>
                        </div>
                    </td>
                    
                    <?php if ($level == 'admin'): ?>
                    <td class="text-center"> 
                        <div class="d-flex justify-content-center gap-2">
                            <a href="edit.php?id=<?= $d['kd_matpel'] ?>" class="btn btn-action btn-light text-primary border-0" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a> 
                            <a href="?hapus=<?= $d['kd_matpel'] ?>" onclick="return confirm('Hapus mata pelajaran <?= htmlspecialchars($d['nama_matpel']) ?>?')" 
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
        <?php if(mysqli_num_rows($q) == 0): ?>
            <div class="text-center py-5">
                <i class="bi bi-book-half display-1 text-muted opacity-25"></i>
                <p class="text-muted mt-3">Data mata pelajaran belum tersedia.</p>
            </div>
        <?php endif; ?>
    </div> 
</div> 

<?php include "../layout/footer.php"; ?>