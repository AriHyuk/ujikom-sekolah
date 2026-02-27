<?php 
include '../auth/cek_admin.php';
include "../config/koneksi.php"; 

if (isset($_POST['simpan'])) { 
    $kd     = $_POST['kd_kompetensi'];
    $nama   = $_POST['nama_kompetensi'];
    $prog   = $_POST['prog_keahlian'];

    // Cek duplikasi kode dgn Prepared Statement
    $stmt_cek = mysqli_prepare($conn, "SELECT kd_kompetensi FROM kompetensi WHERE kd_kompetensi = ?");
    mysqli_stmt_bind_param($stmt_cek, "s", $kd);
    mysqli_stmt_execute($stmt_cek);
    mysqli_stmt_store_result($stmt_cek);
    
    if(mysqli_stmt_num_rows($stmt_cek) > 0){
        $error = "Kode Kompetensi sudah ada!";
    } else {
        $stmt_insert = mysqli_prepare($conn, "INSERT INTO kompetensi (kd_kompetensi, nama_kompetensi, prog_keahlian) VALUES (?, ?, ?)");
        mysqli_stmt_bind_param($stmt_insert, "sss", $kd, $nama, $prog);
        if(mysqli_stmt_execute($stmt_insert)){
            header("Location: index.php?pesan=simpan");
        } else {
            $error = "Gagal menyimpan data kompetensi.";
        }
        mysqli_stmt_close($stmt_insert);
    }
    mysqli_stmt_close($stmt_cek);
} 
?> 

<!DOCTYPE html> 
<html> 
<head> 
    <title>Tambah Kompetensi</title> 
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css"> 
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .form-control { padding: 10px 15px; border-radius: 8px; border: 1px solid #dee2e6; }
        .input-group-text { background-color: #f8f9fa; border-radius: 8px 0 0 8px; }
    </style>
</head> 
<body> 

<div class="container mt-5"> 
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-primary text-white py-3 rounded-top-4">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle me-2"></i> Tambah Kompetensi</h5>
                </div>
                <div class="card-body p-4">
                    
                    <?php if(isset($error)): echo "<div class='alert alert-danger'>$error</div>"; endif; ?>

                    <form method="post"> 
                        <div class="mb-3"> 
                            <label class="form-label small fw-bold text-muted">Kode Kompetensi</label> 
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-hash"></i></span>
                                <input type="text" name="kd_kompetensi" class="form-control" placeholder="Cth: RPL" required> 
                            </div>
                        </div> 
                 
                        <div class="mb-3"> 
                            <label class="form-label small fw-bold text-muted">Nama Kompetensi (Jurusan)</label> 
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-mortarboard"></i></span>
                                <input type="text" name="nama_kompetensi" class="form-control" placeholder="Cth: Rekayasa Perangkat Lunak" required> 
                            </div>
                        </div> 
                 
                        <div class="mb-3"> 
                            <label class="form-label small fw-bold text-muted">Program Keahlian</label> 
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-diagram-3"></i></span>
                                <input type="text" name="prog_keahlian" class="form-control" placeholder="Cth: Teknik Komputer dan Informatika" required> 
                            </div>
                        </div> 
                 
                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="index.php" class="btn btn-light border px-4">Batal</a>
                            <button type="submit" name="simpan" class="btn btn-primary px-4 fw-medium">
                                <i class="bi bi-save me-2"></i>Simpan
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