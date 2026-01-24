<?php 
include '../config/koneksi.php';
$nis_id = $_GET['nis'];
$data = mysqli_query($conn, "SELECT * FROM siswa WHERE nis='$nis_id'");
$s = mysqli_fetch_array($data);

if (isset($_POST['update'])) {
    $nama = $_POST['nama_siswa'];
    $kd_komp = $_POST['kd_kompetensi'];
    $telp = $_POST['no_telepon'];

    $u = "UPDATE siswa SET nama_siswa='$nama', kd_kompetensi='$kd_komp', no_telepon='$telp' WHERE nis='$nis_id'";
    if(mysqli_query($conn, $u)) header("Location: index.php");
}
?>
<option value="<?php echo $k['kd_kompetensi']; ?>" <?php echo ($k['kd_kompetensi'] == $s['kd_kompetensi']) ? 'selected' : ''; ?>>
    <?php echo $k['nama_kompetensi']; ?>
</option>