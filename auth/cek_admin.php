<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("location:../auth/login.php");
    exit();
}

if ($_SESSION['level'] != 'admin') {
    echo "<script>alert('Akses Ditolak! Anda tidak memiliki izin operasi ini.'); window.location='../auth/login.php';</script>";
    exit();
}
?>
