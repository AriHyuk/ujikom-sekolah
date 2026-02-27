<?php 
include '../auth/cek_admin.php';
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nip        = $_POST['nip'];
    $nama       = $_POST['nama_guru'];
    $tempat     = $_POST['tempat_lahir'];
    $tgl        = $_POST['tgl_lahir'];
    $jk         = $_POST['jenkel'];
    $alamat     = $_POST['alamat'];
    $hp         = $_POST['no_hp'];
    $pend       = $_POST['pend_akhir'];

    // Cek apakah NIP sudah ada
    $stmt_cek = mysqli_prepare($conn, "SELECT nip FROM guru WHERE nip = ?");
    mysqli_stmt_bind_param($stmt_cek, "s", $nip);
    mysqli_stmt_execute($stmt_cek);
    mysqli_stmt_store_result($stmt_cek);
    
    if(mysqli_stmt_num_rows($stmt_cek) > 0){
        $error = "NIP sudah terdaftar!";
    } else {
        // 1. Simpan Data Guru
        $stmt_guru = mysqli_prepare($conn, "INSERT INTO guru (nip, nama_guru, tempat_lahir, tgl_lahir, jenkel, alamat, no_hp, pend_akhir) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt_guru, "ssssssss", $nip, $nama, $tempat, $tgl, $jk, $alamat, $hp, $pend);
        
        if(mysqli_stmt_execute($stmt_guru)){
            // 2. OTOMATIS BUAT AKUN LOGIN (Bonus Fitur)
            $pass_default = md5('123456');
            $status = 'aktif';
            $level_guru = 'guru';
            
            $stmt_user = mysqli_prepare($conn, "INSERT INTO users (username, password, level, nip, status) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt_user, "sssss", $nip, $pass_default, $level_guru, $nip, $status);
            mysqli_stmt_execute($stmt_user);
            mysqli_stmt_close($stmt_user);

            header("Location: index.php?pesan=simpan");
        } else {
            $error = "Gagal menyimpan data guru.";
        }
        mysqli_stmt_close($stmt_guru);
    }
    mysqli_stmt_close($stmt_cek);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Guru Baru</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .form-control, .form-select { padding: 10px 15px; border-radius: 8px; border: 1px solid #dee2e6; }
        .form-control:focus, .form-select:focus { border-color: #0d6efd; box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1); }
        .input-group-text { background-color: #f8f9fa; border: 1px solid #dee2e6; border-radius: 8px 0 0 8px; color: #6c757d; }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-primary text-white py-3 rounded-top-4">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-person-plus-fill me-2"></i> Tambah Data Guru</h5>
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
                                <label class="form-label small fw-bold text-muted">Nomor Induk Pegawai (NIP)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-card-heading"></i></span>
                                    <input type="number" name="nip" class="form-control" placeholder="Cth: 198501..." required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <input type="text" name="nama_guru" class="form-control" placeholder="Nama beserta gelar" required>
                                </div>
                            </div>

                            <div class="col-12 my-1"><hr class="text-muted opacity-25"></div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Tempat Lahir</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                    <input type="text" name="tempat_lahir" class="form-control">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Tanggal Lahir</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-date"></i></span>
                                    <input type="date" name="tgl_lahir" class="form-control">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Jenis Kelamin</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-gender-ambiguous"></i></span>
                                    <select name="jenkel" class="form-select">
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">No. Handphone</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-whatsapp"></i></span>
                                    <input type="text" name="no_hp" class="form-control" placeholder="08...">
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label class="form-label small fw-bold text-muted">Pendidikan Terakhir</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-mortarboard"></i></span>
                                    <select name="pend_akhir" class="form-select">
                                        <option value="S1">S1 - Sarjana</option>
                                        <option value="S2">S2 - Magister</option>
                                        <option value="S3">S3 - Doktor</option>
                                        <option value="D3">D3 - Diploma</option>
                                        <option value="SMA/SMK">SMA / SMK</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label small fw-bold text-muted">Alamat Lengkap</label>
                                <textarea name="alamat" class="form-control" rows="2" placeholder="Jalan, RT/RW, Kelurahan..."></textarea>
                            </div>

                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="index.php" class="btn btn-light border px-4">Batal</a>
                            <button type="submit" name="simpan" class="btn btn-primary px-4 fw-medium">
                                <i class="bi bi-save me-2"></i>Simpan Data
                            </button>
                        </div>
                    </form>
                    
                    <div class="mt-3 text-center">
                        <small class="text-muted fst-italic">*Akun login akan dibuat otomatis dengan Password: 123456</small>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>