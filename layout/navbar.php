<?php
$level_label = ($_SESSION['level'] == 'admin') ? 'Administrator' : 'Tenaga Pengajar';
$user_color = ($_SESSION['level'] == 'admin') ? '0d6efd' : '0d2850';
?>
<!-- TOP NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white py-3 px-4 shadow-sm mb-4">
    <div class="d-flex align-items-center w-100 justify-content-between">
        <button class="btn btn-outline-primary btn-sm" id="menu-toggle">
            <i class="bi bi-list"></i>
        </button>
        
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown">
                <div class="text-end me-2 d-none d-sm-block">
                    <span class="d-block fw-bold small"><?= $username ?></span>
                    <span class="d-block small text-muted"><?= $level_label ?></span>
                </div>
                <!-- Avatar generator -->
                <img src="https://ui-avatars.com/api/?name=<?= $username ?>&background=<?= $user_color ?>&color=fff" class="rounded-circle" width="40" height="40">
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                <li><a class="dropdown-item" href="#">Profil Saya</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="../auth/logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>
<!-- END TOP NAVBAR -->
