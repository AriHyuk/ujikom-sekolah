<?php 
include '../auth/cek_admin.php';
include '../config/koneksi.php';

if (!isset($_GET['nis'])) { header("Location: index.php"); exit; }
$nis_id = $_GET['nis'];

// Ambil data siswa lama dengan Prepared Statement
$stmt_select = mysqli_prepare($conn, "SELECT * FROM siswa WHERE nis = ?");
mysqli_stmt_bind_param($stmt_select, "s", $nis_id);
mysqli_stmt_execute($stmt_select);
$result = mysqli_stmt_get_result($stmt_select);
$s = mysqli_fetch_array($result);
mysqli_stmt_close($stmt_select);

if (!$s) { echo "Data siswa tidak ditemukan!"; exit; }

// Logika Update dengan Prepared Statement
if (isset($_POST['update'])) {
    $nama    = $_POST['nama_siswa'];
    $kd_komp = $_POST['kd_kompetensi'];
    $telp    = $_POST['no_telepon'];
    $tempat  = $_POST['tempat_lahir'];
    $tgl     = $_POST['tgl_lahir'];
    $alamat  = $_POST['alamat'];

    $stmt_update = mysqli_prepare($conn, "UPDATE siswa SET nama_siswa=?, kd_kompetensi=?, no_telepon=?, tempat_lahir=?, tgl_lahir=?, alamat=? WHERE nis=?");
    mysqli_stmt_bind_param($stmt_update, "sssssss", $nama, $kd_komp, $telp, $tempat, $tgl, $alamat, $nis_id);
          
    if(mysqli_stmt_execute($stmt_update)) {
        header("Location: index.php?pesan=update");
    } else {
        $error = "Gagal update data siswa.";
    }
    mysqli_stmt_close($stmt_update);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Siswa</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .form-control, .form-select { padding: 10px 15px; border-radius: 8px; border: 1px solid #dee2e6; }
        .input-group-text { background-color: #f8f9fa; border-radius: 8px 0 0 8px; }
        .bg-readonly { background-color: #e9ecef; cursor: not-allowed; }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-warning py-3 rounded-top-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-pencil-square me-2"></i> Edit Data Siswa</h5>
                    <span class="badge bg-white text-dark shadow-sm">NIS: <?php echo $s['nis']; ?></span>
                </div>
                <div class="card-body p-4">
                    
                    <?php if(isset($error)): echo "<div class='alert alert-danger'>$error</div>"; endif; ?>

                    <form action="" method="POST">
                        <div class="row g-3">
                            
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">NIS (Permanen)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-readonly"><i class="bi bi-lock-fill"></i></span>
                                    <input type="text" class="form-control bg-readonly" value="<?php echo $s['nis']; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" name="nama_siswa" class="form-control" value="<?php echo $s['nama_siswa']; ?>" required>
                                </div>
                            </div>

                            <div class="col-12 my-1"><hr class="text-muted opacity-25"></div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Kompetensi Keahlian</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-mortarboard"></i></span>
                                    <select name="kd_kompetensi" class="form-select" required>
                                        <?php 
                                        $komp = mysqli_query($conn, "SELECT * FROM kompetensi");
                                        while($k = mysqli_fetch_array($komp)){
                                            $selected = ($k['kd_kompetensi'] == $s['kd_kompetensi']) ? 'selected' : '';
                                            echo "<option value='".$k['kd_kompetensi']."' $selected>".$k['nama_kompetensi']."</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">No. Telepon</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                    <input type="text" name="no_telepon" class="form-control" value="<?php echo $s['no_telepon']; ?>">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" value="<?php echo $s['tempat_lahir']; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir" class="form-control" value="<?php echo $s['tgl_lahir']; ?>">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-muted">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="2"><?php echo $s['alamat']; ?></textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="index.php" class="btn btn-light border px-4">Batal</a>
                            <button type="submit" name="update" class="btn btn-warning px-4 fw-bold">
                                <i class="bi bi-check-lg me-2"></i> Update Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>