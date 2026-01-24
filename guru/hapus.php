<?php 
include './config/koneksi.php';
$nip = $_GET['nip'];

// Pastikan NIP tidak kosong
if(isset($nip)) {
    $hapus = mysqli_query($conn, "DELETE FROM guru WHERE nip='$nip'");
    if($hapus) {
        header("location:index.php?pesan=hapus_berhasil");
    } else {
        echo "Gagal menghapus: " . mysqli_error($conn);
    }
}
?>