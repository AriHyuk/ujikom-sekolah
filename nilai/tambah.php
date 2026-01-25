<?php 
include '../config/koneksi.php';

if (isset($_POST['simpan'])) {
    $nis        = mysqli_real_escape_string($conn, $_POST['nis']);
    $kd_matpel  = mysqli_real_escape_string($conn, $_POST['kd_matpel']);
    $nilai_p    = $_POST['nilai_p'];
    $nilai_k    = $_POST['nilai_k'];
    $semester   = $_POST['semester'];
    $tapel      = mysqli_real_escape_string($conn, $_POST['tapel']);

    if ($nilai_p > 100 || $nilai_k > 100) {
        $error = "Nilai tidak boleh lebih dari 100!";
    } else {
        $q = "INSERT INTO nilai (nis, kd_matpel, nilai_p, nilai_k, semester, tapel) 
              VALUES ('$nis', '$kd_matpel', '$nilai_p', '$nilai_k', '$semester', '$tapel')";
        if(mysqli_query($conn, $q)) header("Location: index.php?pesan=simpan_berhasil");
        else $error = "Gagal Simpan: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Input Nilai Baru</title>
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
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i> Form Input Nilai</h5>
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
                                <label class="form-label small fw-bold text-muted">Nama Siswa</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <select name="nis" class="form-select" required>
                                        <option value="">-- Pilih Siswa --</option>
                                        <?php 
                                        $s = mysqli_query($conn, "SELECT * FROM siswa ORDER BY nama_siswa ASC");
                                        while($rs = mysqli_fetch_array($s)) echo "<option value='".$rs['nis']."'>".$rs['nama_siswa']."</option>";
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Mata Pelajaran</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-book"></i></span>
                                    <select name="kd_matpel" class="form-select" required>
                                        <option value="">-- Pilih Matpel --</option>
                                        <?php 
                                        $m = mysqli_query($conn, "SELECT * FROM matpel ORDER BY nama_matpel ASC");
                                        while($rm = mysqli_fetch_array($m)) echo "<option value='".$rm['kd_matpel']."'>".$rm['nama_matpel']."</option>";
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 my-2"><hr class="text-muted opacity-25"></div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Nilai Pengetahuan (P)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-file-earmark-text"></i></span>
                                    <input type="number" step="0.01" name="nilai_p" class="form-control" placeholder="0 - 100" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Nilai Keterampilan (K)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-gear"></i></span>
                                    <input type="number" step="0.01" name="nilai_k" class="form-control" placeholder="0 - 100" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Semester</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                    <select name="semester" class="form-select">
                                        <option value="Ganjil">Ganjil</option>
                                        <option value="Genap">Genap</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Tahun Pelajaran</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-clock-history"></i></span>
                                    <input type="text" name="tapel" class="form-control" value="2025/2026" required>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="index.php" class="btn btn-light border px-4">Batal</a>
                            <button type="submit" name="simpan" class="btn btn-primary px-4 fw-medium">
                                <i class="bi bi-save me-2"></i>Simpan Nilai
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