<?php 
// Pastikan session sudah dimulai di file utama
$level = $_SESSION['level'] ?? 'admin'; // Fallback ke admin untuk demo
$username = $_SESSION['username'] ?? 'User';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard SIAKAD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #4e73df;
            --dark-color: #2c3e50;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fc;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        #sidebar {
            min-width: var(--sidebar-width);
            max-width: var(--sidebar-width);
            min-height: 100vh;
            background-color: var(--dark-color);
            transition: all 0.3s;
            z-index: 1000;
        }

        #sidebar .sidebar-header {
            padding: 20px;
            background: rgba(0,0,0,0.1);
            text-align: center;
        }

        #sidebar ul.components {
            padding: 20px 0;
        }

        #sidebar ul li a {
            padding: 12px 25px;
            display: block;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: 0.2s;
            font-size: 0.9rem;
        }

        #sidebar ul li a:hover {
            color: #fff;
            background: rgba(255,255,255,0.1);
        }

        #sidebar ul li a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        #sidebar ul li.active > a {
            color: #fff;
            background: var(--primary-color);
            border-left: 4px solid #fff;
        }

        /* Content Area */
        #content {
            width: 100%;
            min-height: 100vh;
        }

        .topbar {
            height: 70px;
            background: #fff;
            display: flex;
            align-items: center;
            padding: 0 25px;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
        }

        .main-container {
            padding: 30px;
        }

        @media (max-width: 768px) {
            #sidebar { margin-left: calc(-1 * var(--sidebar-width)); }
            #sidebar.active { margin-left: 0; }
        }
    </style>
</head>
<body>

<div class="d-flex">
    <nav id="sidebar">
        <div class="sidebar-header">
            <h4 class="text-white fw-bold mb-0"><i class="bi bi-mortarboard-fill"></i> SIAKAD</h4>
        </div>

        <ul class="list-unstyled components">
            <?php if($level == 'admin'): ?>
                <li class="active">
                    <a href="../dashboard/admin.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                </li>
                <li class="text-secondary px-4 small fw-bold mt-3 mb-1 text-uppercase">Data Master</li>
                <li><a href="../user/index.php"><i class="bi bi-people"></i> Manajemen User</a></li>
                <li><a href="../kompetensi/index.php"><i class="bi bi-journal-check"></i> Kompetensi</a></li>
                <li><a href="../guru/index.php"><i class="bi bi-person-badge"></i> Data Guru</a></li>
                <li><a href="../siswa/index.php"><i class="bi bi-person-walking"></i> Data Siswa</a></li>
                
                <li class="text-secondary px-4 small fw-bold mt-3 mb-1 text-uppercase">Akademik</li>
                <li><a href="../matpel/index.php"><i class="bi bi-book"></i> Mata Pelajaran</a></li>
                <li><a href="../nilai/index.php"><i class="bi bi-pencil-square"></i> Input Nilai</a></li>
                <li><a href="../laporan/nilai.php"><i class="bi bi-file-earmark-bar-graph"></i> Laporan</a></li>
            <?php endif; ?>

            <?php if($level == 'guru'): ?>
                <li class="active">
                    <a href="../dashboard/guru.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                </li>
                <li><a href="../nilai/index.php"><i class="bi bi-pencil-square"></i> Input Nilai Siswa</a></li>
                <li><a href="../laporan/nilai.php"><i class="bi bi-file-earmark-text"></i> Laporan Nilai</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <div id="content">
        <header class="topbar justify-content-between">
            <button type="button" id="sidebarCollapse" class="btn btn-light border d-md-none">
                <i class="bi bi-list"></i>
            </button>
            
            <div class="ms-auto d-flex align-items-center">
                <div class="me-3 text-end d-none d-sm-block">
                    <div class="fw-bold mb-0"><?= $username; ?></div>
                    <small class="text-muted text-uppercase" style="font-size: 0.7rem;"><?= $level; ?></small>
                </div>
                <div class="dropdown">
                    <a href="#" class="d-block link-dark text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                        <img src="https://ui-avatars.com/api/?name=<?= $username; ?>&background=4e73df&color=fff" alt="mdo" width="40" height="40" class="rounded-circle border">
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="../auth/logout.php"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="main-container">
            <div class="container-fluid">
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800">Dashboard <?= ucfirst($level); ?></h1>
                    <a href="#" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
                        <i class="bi bi-download me-1"></i> Generate Report
                    </a>
                </div>

                <div class="row">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm p-4">
                            <h5>Selamat datang kembali, <?= $username; ?>!</h5>
                            <p class="text-muted">Gunakan menu di samping untuk mengelola data sistem akademik.</p>
                        </div>
                    </div>
                </div>

            </div>
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Script untuk toggle sidebar di mobile
    document.getElementById('sidebarCollapse').addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('active');
    });
</script>
</body>
</html>