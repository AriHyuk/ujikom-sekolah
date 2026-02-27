<?php 
include '../auth/cek_admin.php';
include '../config/koneksi.php';

if (!isset($_GET['nip'])) { header("Location: index.php"); exit; }
$id_nip = $_GET['nip'];

// Ambil data lama
$stmt_select = mysqli_prepare($conn, "SELECT * FROM guru WHERE nip = ?");
mysqli_stmt_bind_param($stmt_select, "s", $id_nip);
mysqli_stmt_execute($stmt_select);
$result = mysqli_stmt_get_result($stmt_select);
$d = mysqli_fetch_array($result);
mysqli_stmt_close($stmt_select);

if (!$d) { echo "Data guru tidak ditemukan!"; exit; }

// Logika Update
if (isset($_POST['update'])) {
    $nama   = $_POST['nama_guru'];
    $tempat = $_POST['tempat_lahir'];
    $tgl    = $_POST['tgl_lahir'];
    $jk     = $_POST['jenkel'];
    $alamat = $_POST['alamat'];
    $hp     = $_POST['no_hp'];
    $pend   = $_POST['pend_akhir'];
    
    $stmt_update = mysqli_prepare($conn, "UPDATE guru SET nama_guru=?, tempat_lahir=?, tgl_lahir=?, jenkel=?, alamat=?, no_hp=?, pend_akhir=? WHERE nip=?");
    mysqli_stmt_bind_param($stmt_update, "ssssssss", $nama, $tempat, $tgl, $jk, $alamat, $hp, $pend, $id_nip);

    if (mysqli_stmt_execute($stmt_update)) {
        header("Location: index.php?pesan=update");
    } else {
        $error = "Gagal Update data guru.";
    }
    mysqli_stmt_close($stmt_update);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Guru</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .form-control, .form-select { padding: 10px 15px; border-radius: 8px; border: 1px solid #dee2e6; }
        .input-group-text { background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px 0 0 8px; }
        .bg-readonly { background-color: #e9ecef; color: #6c757d; cursor: not-allowed; }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-warning py-3 rounded-top-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-pencil-square me-2"></i> Edit Data Guru</h5>
                    <span class="badge bg-white text-dark shadow-sm">NIP: <?php echo $d['nip']; ?></span>
                </div>
                <div class="card-body p-4">

                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger rounded-3 border-0 shadow-sm">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="row g-3">
                            
                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-muted">NIP (Permanen)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-readonly"><i class="bi bi-lock-fill"></i></span>
                                    <input type="text" class="form-control bg-readonly" value="<?php echo $d['nip']; ?>" readonly>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" name="nama_guru" class="form-control" value="<?php echo $d['nama_guru']; ?>" required>
                                </div>
                            </div>

                            <div class="col-12 my-1"><hr class="text-muted opacity-25"></div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" value="<?php echo $d['tempat_lahir']; ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir" class="form-control" value="<?php echo $d['tgl_lahir']; ?>">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Jenis Kelamin</label>
                                <select name="jenkel" class="form-select">
                                    <option value="L" <?php echo ($d['jenkel'] == 'L') ? 'selected' : ''; ?>>Laki-laki</option>
                                    <option value="P" <?php echo ($d['jenkel'] == 'P') ? 'selected' : ''; ?>>Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">No. Handphone</label>
                                <input type="text" name="no_hp" class="form-control" value="<?php echo $d['no_hp']; ?>">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-muted">Pendidikan Terakhir</label>
                                <select name="pend_akhir" class="form-select">
                                    <option value="S1" <?php echo ($d['pend_akhir'] == 'S1') ? 'selected' : ''; ?>>S1 - Sarjana</option>
                                    <option value="S2" <?php echo ($d['pend_akhir'] == 'S2') ? 'selected' : ''; ?>>S2 - Magister</option>
                                    <option value="S3" <?php echo ($d['pend_akhir'] == 'S3') ? 'selected' : ''; ?>>S3 - Doktor</option>
                                    <option value="D3" <?php echo ($d['pend_akhir'] == 'D3') ? 'selected' : ''; ?>>D3 - Diploma</option>
                                    <option value="SMA/SMK" <?php echo ($d['pend_akhir'] == 'SMA/SMK') ? 'selected' : ''; ?>>SMA / SMK</option>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-muted">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="2"><?php echo $d['alamat']; ?></textarea>
                            </div>

                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="index.php" class="btn btn-light border px-4">Batal</a>
                            <button type="submit" name="update" class="btn btn-warning px-4 fw-bold">
                                <i class="bi bi-check-circle-fill me-2"></i>Update Data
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