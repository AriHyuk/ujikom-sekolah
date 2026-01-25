<?php 
include "../config/koneksi.php"; 

// Mengambil statistik untuk ringkasan di header
$count_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM matpel");
$total_matpel = mysqli_fetch_assoc($count_query)['total'];
?> 
 
<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mata Pelajaran - SIAKAD</title> 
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
        .badge-info-custom {
            background-color: #e0f2fe;
            color: #0369a1;
            font-weight: 600;
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            font-size: 0.75rem;
        }
        .badge-teacher {
            background-color: #f0fdf4;
            color: #166534;
            font-weight: 500;
            border: 1px solid #dcfce7;
            padding: 0.4rem 0.8rem;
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
                    <li class="breadcrumb-item active">Mata Pelajaran</li>
                </ol>
            </nav>
            <h2 class="fw-bold m-0">Kurikulum Mata Pelajaran</h2>
            <p class="text-muted mt-1">Total beban ajar: <strong><?= $total_matpel ?></strong> mata pelajaran terdaftar.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <a href="../dashboard/admin.php" class="btn btn-outline-secondary btn-sm rounded-3 me-2">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <a href="tambah.php" class="btn btn-primary rounded-3 px-4 shadow-sm fw-semibold">
                <i class="bi bi-plus-lg me-2"></i>Tambah Matpel
            </a>
        </div>
    </div>

    <div class="card main-card mb-4">
        <div class="card-body p-3">
            <div class="row g-3">
                <div class="col-md-5 position-relative">
                    <i class="bi bi-search search-icon"></i>
                    <input type="text" id="matpelSearch" class="form-control search-box" placeholder="Cari nama matpel atau guru pengampu...">
                </div>
            </div>
        </div>
    </div>

    <div class="card main-card overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="matpelTable"> 
                <thead> 
                    <tr> 
                        <th class="ps-4">No</th> 
                        <th>Kode</th> 
                        <th>Mata Pelajaran</th> 
                        <th class="text-center">Jam</th> 
                        <th class="text-center">Tingkat</th> 
                        <th>Kompetensi & Guru</th> 
                        <th class="text-center">Aksi</th> 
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
                    <td><code class="fw-bold text-primary"><?= $d['kd_matpel'] ?></code></td> 
                    <td>
                        <div class="fw-bold text-dark"><?= $d['nama_matpel'] ?></div>
                    </td> 
                    <td class="text-center">
                        <span class="badge bg-light text-dark border"><?= $d['jumlah_jam'] ?> Jam</span>
                    </td> 
                    <td class="text-center">
                        <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary px-3">Kelas <?= $d['tingkat'] ?></span>
                    </td> 
                    <td>
                        <div class="mb-1"><span class="badge-info-custom"><?= $d['nama_kompetensi'] ?></span></div>
                        <div><span class="badge-teacher small"><i class="bi bi-person-check me-1"></i><?= $d['nama_guru'] ?></span></div>
                    </td>
                    <td class="text-center"> 
                        <div class="d-flex justify-content-center gap-2">
                            <a href="edit.php?id=<?= $d['kd_matpel'] ?>" class="btn btn-warning btn-action text-white shadow-sm" title="Edit">
                                <i class="bi bi-pencil-square"></i>
                            </a> 
                            <a href="hapus.php?id=<?= $d['kd_matpel'] ?>" onclick="return confirm('Hapus mata pelajaran ini?')" 
                               class="btn btn-danger btn-action shadow-sm" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </a> 
                        </div>
                    </td> 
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Live Search
    document.getElementById('matpelSearch').addEventListener('keyup', function() {
        let value = this.value.toLowerCase();
        let rows = document.querySelectorAll('#matpelTable tbody tr');
        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
        });
    });
</script>
</body> 
</html>