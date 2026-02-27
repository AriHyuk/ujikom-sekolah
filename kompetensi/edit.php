<?php 
include '../auth/cek_admin.php';
include "../config/koneksi.php"; 

if(!isset($_GET['id'])){ header("Location: index.php"); exit; }
$id = $_GET['id'];

$stmt_select = mysqli_prepare($conn, "SELECT * FROM kompetensi WHERE kd_kompetensi = ?");
mysqli_stmt_bind_param($stmt_select, "s", $id);
mysqli_stmt_execute($stmt_select);
$result = mysqli_stmt_get_result($stmt_select);
$data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt_select);

if(!$data){ echo "Data tidak ditemukan"; exit; }

if (isset($_POST['update'])) { 
    $nama = $_POST['nama_kompetensi'];
    $prog = $_POST['prog_keahlian'];

    $stmt_update = mysqli_prepare($conn, "UPDATE kompetensi SET nama_kompetensi = ?, prog_keahlian = ? WHERE kd_kompetensi = ?");
    mysqli_stmt_bind_param($stmt_update, "sss", $nama, $prog, $id);
    
    if(mysqli_stmt_execute($stmt_update)) {
        header("Location: index.php?pesan=update");
    } else {
        $error = "Gagal Update data kompetensi.";
    }
    mysqli_stmt_close($stmt_update);
} 
?> 
<!DOCTYPE html> 
<html> 
<head> 
    <title>Edit Kompetensi</title> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css"> 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .form-control { padding: 10px 15px; border-radius: 8px; border: 1px solid #dee2e6; }
        .bg-readonly { background-color: #e9ecef; cursor: not-allowed; }
    </style>
</head> 
<body> 
<div class="container mt-5"> 
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-warning py-3 rounded-top-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-pencil-square me-2"></i> Edit Kompetensi</h5>
                    <span class="badge bg-white text-dark shadow-sm">Kode: <?= $data['kd_kompetensi'] ?></span>
                </div>
                <div class="card-body p-4">

                    <?php if(isset($error)): echo "<div class='alert alert-danger'>$error</div>"; endif; ?>

                    <form method="post"> 
                        <div class="mb-3"> 
                            <label class="form-label small fw-bold text-muted">Kode Kompetensi (Permanen)</label> 
                            <div class="input-group">
                                <span class="input-group-text bg-readonly"><i class="bi bi-lock-fill"></i></span>
                                <input type="text" class="form-control bg-readonly" value="<?= $data['kd_kompetensi'] ?>" readonly> 
                            </div>
                        </div> 
                 
                        <div class="mb-3"> 
                            <label class="form-label small fw-bold text-muted">Nama Kompetensi</label> 
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-mortarboard"></i></span>
                                <input type="text" name="nama_kompetensi" value="<?= $data['nama_kompetensi'] ?>" class="form-control" required> 
                            </div>
                        </div> 
                 
                        <div class="mb-3"> 
                            <label class="form-label small fw-bold text-muted">Program Keahlian</label> 
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-diagram-3"></i></span>
                                <input type="text" name="prog_keahlian" value="<?= $data['prog_keahlian'] ?>" class="form-control" required> 
                            </div>
                        </div> 
                 
                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="index.php" class="btn btn-light border px-4">Batal</a>
                            <button type="submit" name="update" class="btn btn-warning px-4 fw-bold">
                                <i class="bi bi-check-lg me-2"></i> Update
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