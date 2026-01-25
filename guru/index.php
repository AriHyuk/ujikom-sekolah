<?php 
include '../config/koneksi.php';

// Logika Hapus
if (isset($_GET['hapus'])) {
    $nip = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM guru WHERE nip='$nip'");
    header("Location: index.php"); 
}

// Mengambil total guru untuk header
$count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM guru");
$count_data = mysqli_fetch_assoc($count_query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Data Guru</title>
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
        .breadcrumb-item + .breadcrumb-item::before {
            content: "•";
            color: #cbd5e1;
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
            padding: 0.5rem;
            line-height: 0;
            border-radius: 10px;
            transition: 0.3s;
        }
        .btn-add {
            background-color: #0d6efd;
            border: none;
            padding: 0.6rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-add:hover {
            background-color: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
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
        .avatar-circle {
            width: 40px;
            height: 40px;
            background-color: #e2e8f0;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #64748b;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="../dashboard/admin.php" class="text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active">Data Guru</li>
                </ol>
            </nav>
            <h2 class="fw-bold m-0">Daftar Tenaga Pengajar</h2>
            <p class="text-muted mt-1">Mengelola total <strong><?= $count_data['total']; ?></strong> guru terdaftar</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <a href="../dashboard/admin.php" class="btn btn-outline-secondary btn-sm me-2 rounded-3">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <a href="tambah.php" class="btn btn-primary btn-add shadow-sm">
                <i class="bi bi-plus-lg me-2"></i>Tambah Guru Baru
            </a>
        </div>
    </div>

    <div class="card main-card mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-4 position-relative">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" id="searchInput" class="form-control search-box" placeholder="Cari NIP atau Nama Guru...">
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
            <table class="table table-hover mb-0" id="teacherTable">
                <thead>
                    <tr>
                        <th class="ps-4">Profil</th>
                        <th>NIP</th>
                        <th>Informasi Guru</th>
                        <th class="text-center">L/P</th>
                        <th>Pendidikan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = mysqli_query($conn, "SELECT * FROM guru");
                    while($d = mysqli_fetch_array($query)){
                    ?>
                    <tr>
                        <td class="ps-4">
                            <div class="avatar-circle">
                                <?= strtoupper(substr($d['nama_guru'], 0, 1)); ?>
                            </div>
                        </td>
                        <td><span class="fw-bold text-primary"><?= $d['nip']; ?></span></td>
                        <td>
                            <div class="fw-bold text-dark"><?= $d['nama_guru']; ?></div>
                            <small class="text-muted"><i class="bi bi-whatsapp me-1"></i><?= $d['no_hp']; ?></small>
                        </td>
                        <td class="text-center">
                            <span class="badge <?= $d['jenkel'] == 'L' ? 'bg-info' : 'bg-danger'; ?> bg-opacity-10 <?= $d['jenkel'] == 'L' ? 'text-info' : 'text-danger'; ?> rounded-pill px-3">
                                <?= $d['jenkel']; ?>
                            </span>
                        </td>
                        <td>
                            <div class="small fw-medium"><?= $d['pend_akhir']; ?></div>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="edit.php?nip=<?= $d['nip']; ?>" class="btn btn-warning btn-action text-white shadow-sm" title="Edit Data">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="?hapus=<?= $d['nip']; ?>" class="btn btn-danger btn-action shadow-sm" title="Hapus Data" onclick="return confirm('Apakah Anda yakin ingin menghapus data guru ini?')">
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
                <i class="bi bi-folder2-open display-1 text-muted opacity-25"></i>
                <p class="text-muted mt-3">Belum ada data guru yang tersedia.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Live Search Functionality
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchText = this.value.toLowerCase();
        const tableRows = document.querySelectorAll('#teacherTable tbody tr');
        
        tableRows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(searchText) ? '' : 'none';
        });
    });
</script>
</body>
</html>