<?php 
include '../config/koneksi.php';

// LOGIKA HAPUS
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    if (mysqli_query($conn, "DELETE FROM nilai WHERE kd_nilai='$id'")) {
        header("Location: index.php?pesan=hapus");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Nilai - SIAKAD</title>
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
        .badge-value {
            font-weight: 700;
            font-size: 0.9rem;
            padding: 0.5rem 0.8rem;
            border-radius: 8px;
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
                    <li class="breadcrumb-item active">Data Nilai</li>
                </ol>
            </nav>
            <h2 class="fw-bold m-0">Rekapitulasi Nilai</h2>
            <p class="text-muted mt-1">Pantau dan kelola pencapaian akademik siswa.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="../dashboard/guru.php" class="btn btn-outline-secondary btn-sm rounded-3 me-2">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <a href="tambah.php" class="btn btn-primary rounded-3 px-4 shadow-sm fw-semibold">
                <i class="bi bi-plus-lg me-2"></i>Input Nilai Baru
            </a>
        </div>
    </div>

    <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'hapus'): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4 d-flex align-items-center" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            Data nilai berhasil dihapus dari sistem!
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card main-card mb-4">
        <div class="card-body p-3">
            <div class="row g-3">
                <div class="col-md-5 position-relative">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" id="nilaiSearch" class="form-control search-box" placeholder="Cari nama siswa atau mata pelajaran...">
                </div>
            </div>
        </div>
    </div>

    <div class="card main-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="nilaiTable">
                <thead>
                    <tr>
                        <th class="ps-4">Siswa</th>
                        <th>Mata Pelajaran</th>
                        <th class="text-center">P</th>
                        <th class="text-center">K</th>
                        <th class="text-center">Semester</th>
                        <th class="text-center">Tapel</th>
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
                        <td class="ps-4">
                            <div class="fw-bold text-dark mb-0"><?php echo $d['nama_siswa']; ?></div>
                            <small class="text-muted">NIS: <?php echo $d['nis']; ?></small>
                        </td>
                        <td>
                            <span class="fw-medium text-secondary"><?php echo $d['nama_matpel']; ?></span>
                        </td>
                        <td class="text-center">
                            <span class="badge-value bg-primary bg-opacity-10 text-primary">
                                <?php echo $d['nilai_p']; ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge-value bg-success bg-opacity-10 text-success">
                                <?php echo $d['nilai_k']; ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border px-3"><?php echo $d['semester']; ?></span>
                        </td>
                        <td class="text-center">
                            <code class="fw-bold"><?php echo $d['tapel']; ?></code>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="edit.php?kd_nilai=<?php echo $d['kd_nilai']; ?>" class="btn btn-warning btn-action text-white shadow-sm" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="?hapus=<?php echo $d['kd_nilai']; ?>" class="btn btn-danger btn-action shadow-sm" title="Hapus" onclick="return confirm('Yakin hapus nilai ini?')">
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
                <i class="bi bi-clipboard-x display-1 text-muted opacity-25"></i>
                <p class="text-muted mt-3">Belum ada data nilai yang diinputkan.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Live Search
    document.getElementById('nilaiSearch').addEventListener('keyup', function() {
        let value = this.value.toLowerCase();
        let rows = document.querySelectorAll('#nilaiTable tbody tr');
        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
        });
    });
</script>
</body>
</html>