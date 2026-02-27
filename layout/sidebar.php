<?php 
$level = $_SESSION['level'] ?? '';
$username = ucfirst($_SESSION['username'] ?? 'User');
?>

<!-- SIDEBAR -->
<div id="sidebar-wrapper">
    <div class="sidebar-heading text-center py-4">
        <i class="bi bi-mortarboard-fill me-2"></i>SIAKAD<span>.<?= ($level == 'admin') ? 'Pro' : 'Guru' ?></span>
    </div>
    
    <div class="list-group list-group-flush my-3">
        <?php if($level == 'admin'): ?>
            <!-- MENU ADMIN -->
            <a href="../dashboard/admin.php" class="list-group-item list-group-item-action <?= (strpos($_SERVER['REQUEST_URI'], 'dashboard/admin.php') !== false) ? 'active' : '' ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            
            <small class="text-uppercase px-4 mt-4 mb-2 text-white-50" style="font-size: 0.75rem;">Master Data</small>
            <a href="../guru/index.php" class="list-group-item list-group-item-action <?= (strpos($_SERVER['REQUEST_URI'], 'guru/') !== false) ? 'active' : '' ?>">
                <i class="bi bi-person-badge me-2"></i> Data Guru
            </a>
            <a href="../siswa/index.php" class="list-group-item list-group-item-action <?= (strpos($_SERVER['REQUEST_URI'], 'siswa/') !== false) ? 'active' : '' ?>">
                <i class="bi bi-people me-2"></i> Data Siswa
            </a>
            <a href="../matpel/index.php" class="list-group-item list-group-item-action <?= (strpos($_SERVER['REQUEST_URI'], 'matpel/') !== false) ? 'active' : '' ?>">
                <i class="bi bi-book me-2"></i> Mata Pelajaran
            </a>
            <a href="../kompetensi/index.php" class="list-group-item list-group-item-action <?= (strpos($_SERVER['REQUEST_URI'], 'kompetensi/') !== false) ? 'active' : '' ?>">
                <i class="bi bi-award me-2"></i> Kompetensi
            </a>
            
            <small class="text-uppercase px-4 mt-4 mb-2 text-white-50" style="font-size: 0.75rem;">Sistem</small>
            <a href="../user/index.php" class="list-group-item list-group-item-action <?= (strpos($_SERVER['REQUEST_URI'], 'user/') !== false) ? 'active' : '' ?>">
                <i class="bi bi-shield-lock me-2"></i> Manajemen User
            </a>

        <?php elseif($level == 'guru'): ?>
            <!-- MENU GURU -->
            <a href="../dashboard/guru.php" class="list-group-item list-group-item-action <?= (strpos($_SERVER['REQUEST_URI'], 'dashboard/guru.php') !== false) ? 'active' : '' ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
            
            <small class="text-uppercase px-4 mt-4 mb-2 text-white-50" style="font-size: 0.75rem;">Akademik Dasar</small>
            <a href="../guru/index.php" class="list-group-item list-group-item-action <?= (strpos($_SERVER['REQUEST_URI'], 'guru/') !== false) ? 'active' : '' ?>">
                <i class="bi bi-person-badge me-2"></i> Data Guru
            </a>
            <a href="../siswa/index.php" class="list-group-item list-group-item-action <?= (strpos($_SERVER['REQUEST_URI'], 'siswa/') !== false) ? 'active' : '' ?>">
                <i class="bi bi-people me-2"></i> Data Siswa
            </a>
            <a href="../matpel/index.php" class="list-group-item list-group-item-action <?= (strpos($_SERVER['REQUEST_URI'], 'matpel/') !== false) ? 'active' : '' ?>">
                <i class="bi bi-book me-2"></i> Mata Pelajaran
            </a>
            
            <small class="text-uppercase px-4 mt-4 mb-2 text-white-50" style="font-size: 0.75rem;">Penilaian</small>
            <a href="../nilai/index.php" class="list-group-item list-group-item-action <?= (strpos($_SERVER['REQUEST_URI'], 'nilai/') !== false) ? 'active' : '' ?>">
                <i class="bi bi-pencil-square me-2"></i> Kelola Nilai
            </a>
            <a href="../laporan/index.php" class="list-group-item list-group-item-action <?= (strpos($_SERVER['REQUEST_URI'], 'laporan/') !== false) ? 'active' : '' ?>">
                <i class="bi bi-file-earmark-pdf me-2"></i> Laporan Nilai
            </a>
            
        <?php endif; ?>

        <a href="../auth/logout.php" class="list-group-item list-group-item-action text-danger mt-5">
            <i class="bi bi-box-arrow-left me-2"></i> Logout
        </a>
    </div>
</div>
<!-- END SIDEBAR -->

<!-- PAGE CONTENT START -->
<div id="page-content-wrapper">
