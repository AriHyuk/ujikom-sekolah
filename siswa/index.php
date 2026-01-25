<?php 
include '../config/koneksi.php';

// Logika Hapus
if (isset($_GET['hapus'])) {
    $nis = mysqli_real_escape_string($conn, $_GET['hapus']);
    if (mysqli_query($conn, "DELETE FROM siswa WHERE nis='$nis'")) {
        header("Location: index.php?pesan=hapus");
        exit;
    }
}

// Hitung total siswa untuk informasi di header
$total_siswa_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM siswa");
$total_siswa = mysqli_fetch_assoc($total_siswa_query)['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa - SIAKAD</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            color: #334155;
        }
        .main-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .table thead th {
            background-color: #f1f5f9;
            color: #64748b;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            padding: 1.25rem 1rem;
            border: none;
        }
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }
        .btn-action {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            transition: 0.3s;
        }
        .search-box {
            background-color: #f1f5f9;
            border: none;
            border-radius: 12px;
            padding-left: 2.5rem;
        }
        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }
        .badge-jurusan {
            background-color: #e0f2fe;
            color: #0369a1;
            font-weight: 600;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row mb-4 align-items-end">
        <div class="col-md-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="../dashboard/admin.php" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active">Data Siswa</li>
                </ol>
            </nav>
            <h2 class="fw-bold m-0">Daftar Peserta Didik</h2>
            <p class="text-muted mt-1">Total siswa terdaftar: <strong><?= $total_siswa ?></strong> siswa.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="../dashboard/admin.php" class="btn btn-outline-secondary btn-sm rounded-3 me-2">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <a href="tambah.php" class="btn btn-primary rounded-3 px-4 shadow-sm fw-semibold">
                <i class="bi bi-plus-lg me-2"></i>Tambah Siswa Baru
            </a>
        </div>
    </div>

    <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'hapus'): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            Data siswa telah berhasil dihapus dari pangkalan data.
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card main-card mb-4">
        <div class="card-body p-3">
            <div class="row g-3">
                <div class="col-md-5 position-relative">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" id="siswaSearch" class="form-control search-box" placeholder="Cari NIS atau nama siswa...">
                </div>
            </div>
        </div>
    </div>

    <div class="card main-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="siswaTable">
                <thead>
                    <tr>
                        <th class="ps-4">NIS</th>
                        <th>Biodata Siswa</th>
                        <th>Kompetensi Keahlian</th>
                        <th>No. Telepon</th>
                        <th class="text-center">Aksi</th>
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
                            <div class="fw-bold text-dark mb-0"><?php echo $d['nama_siswa']; ?></div>
                            <small class="text-muted">Alamat: <?php echo $d['alamat']; ?></small>
                        </td>
                        <td>
                            <span class="badge-jurusan">
                                <i class="bi bi-mortarboard me-1"></i>
                                <?php echo $d['nama_kompetensi'] ?? 'Belum Ditentukan'; ?>
                            </span>
                        </td>
                        <td>
                            <a href="https://wa.me/<?php echo $d['no_telepon']; ?>" target="_blank" class="text-decoration-none text-muted small">
                                <i class="bi bi-whatsapp text-success me-1"></i>
                                <?php echo $d['no_telepon']; ?>
                            </a>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="edit.php?nis=<?php echo $d['nis']; ?>" class="btn btn-warning btn-action text-white shadow-sm" title="Ubah Data">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="?hapus=<?php echo $d['nis']; ?>" class="btn btn-danger btn-action shadow-sm" title="Hapus Data" onclick="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Live Search Functionality
    document.getElementById('siswaSearch').addEventListener('keyup', function() {
        let value = this.value.toLowerCase();
        let rows = document.querySelectorAll('#siswaTable tbody tr');
        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
        });
    });
</script>
</body>
</html>