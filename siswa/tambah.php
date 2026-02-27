<?php 
include '../auth/cek_admin.php';
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nis        = $_POST['nis'];
    $nama       = $_POST['nama_siswa'];
    $tempat     = $_POST['tempat_lahir'];
    $tgl        = $_POST['tgl_lahir'];
    $alamat     = $_POST['alamat'];
    $telp       = $_POST['no_telepon'];
    $kd_komp    = $_POST['kd_kompetensi'];

    // Cek Duplikasi NIS dengan Prepared Statement
    $stmt_cek = mysqli_prepare($conn, "SELECT nis FROM siswa WHERE nis = ?");
    mysqli_stmt_bind_param($stmt_cek, "s", $nis);
    mysqli_stmt_execute($stmt_cek);
    mysqli_stmt_store_result($stmt_cek);
    
    if(mysqli_stmt_num_rows($stmt_cek) > 0){
        $error = "NIS sudah terdaftar!";
    } else {
        // 1. Simpan Data Siswa dgn Prepared Statement
        $stmt_insert = mysqli_prepare($conn, "INSERT INTO siswa (nis, nama_siswa, tempat_lahir, tgl_lahir, alamat, no_telepon, kd_kompetensi) VALUES (?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt_insert, "sssssss", $nis, $nama, $tempat, $tgl, $alamat, $telp, $kd_komp);
        
        if(mysqli_stmt_execute($stmt_insert)){
            // 2. AUTO BUAT AKUN LOGIN SISWA
            $pass_default = md5('123456');
            $status = 'aktif';
            $level_siswa = 'siswa';
            
            $stmt_user = mysqli_prepare($conn, "INSERT INTO users (username, password, level, nip, status) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt_user, "sssss", $nis, $pass_default, $level_siswa, $nis, $status);
            mysqli_stmt_execute($stmt_user);
            mysqli_stmt_close($stmt_user);

            header("Location: index.php?pesan=simpan");
        } else {
            $error = "Gagal simpan data siswa.";
        }
        mysqli_stmt_close($stmt_insert);
    }
    mysqli_stmt_close($stmt_cek);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Siswa Baru</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .form-control, .form-select { padding: 10px 15px; border-radius: 8px; border: 1px solid #dee2e6; }
        .input-group-text { background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px 0 0 8px; }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary text-white py-3 rounded-top-4">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-person-plus-fill me-2"></i> Form Tambah Siswa</h5>
                </div>
                <div class="card-body p-4">
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger rounded-3 border-0 shadow-sm">
                            <i class="bi bi-exclamation-circle-fill me-2"></i> <?php echo $error; ?>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="row g-3">
                            
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">NIS (Nomor Induk Siswa)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-card-heading"></i></span>
                                    <input type="text" name="nis" class="form-control" placeholder="Cth: 2024001" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" name="nama_siswa" class="form-control" placeholder="Nama Siswa" required>
                                </div>
                            </div>

                            <div class="col-12 my-1"><hr class="text-muted opacity-25"></div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Kompetensi Keahlian</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-mortarboard"></i></span>
                                    <select name="kd_kompetensi" class="form-select" required>
                                        <option value="">-- Pilih Jurusan --</option>
                                        <?php 
                                        $komp = mysqli_query($conn, "SELECT * FROM kompetensi");
                                        while($k = mysqli_fetch_array($komp)){
                                            echo "<option value='".$k['kd_kompetensi']."'>".$k['nama_kompetensi']."</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">No. Telepon</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                    <input type="text" name="no_telepon" class="form-control" placeholder="08...">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Tanggal Lahir</label>
                                <input type="date" name="tgl_lahir" class="form-control">
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-muted">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="2"></textarea>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="index.php" class="btn btn-light border px-4">Batal</a>
                            <button type="submit" name="simpan" class="btn btn-primary px-4 fw-medium">
                                <i class="bi bi-save me-2"></i> Simpan Data
                            </button>
                        </div>
                    </form>
                    <div class="mt-3 text-center">
                        <small class="text-muted fst-italic">*Akun siswa otomatis dibuat. Username: NIS, Pass: 123456</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>