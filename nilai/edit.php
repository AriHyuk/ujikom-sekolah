<?php 
include '../config/koneksi.php';

if (!isset($_GET['kd_nilai'])) { header("Location: index.php"); exit; }
$id_edit = $_GET['kd_nilai'];
$ambil_data = mysqli_query($conn, "SELECT * FROM nilai WHERE kd_nilai = '$id_edit'");
$d = mysqli_fetch_array($ambil_data);

if (!$d) { echo "Data tidak ditemukan!"; exit; }

if (isset($_POST['update'])) {
    $nis        = $_POST['nis'];
    $kd_matpel  = $_POST['kd_matpel'];
    $nilai_p    = $_POST['nilai_p'];
    $nilai_k    = $_POST['nilai_k'];
    $semester   = $_POST['semester'];
    $tapel      = mysqli_real_escape_string($conn, $_POST['tapel']);

    $query_update = "UPDATE nilai SET nis='$nis', kd_matpel='$kd_matpel', nilai_p='$nilai_p', nilai_k='$nilai_k', semester='$semester', tapel='$tapel' WHERE kd_nilai='$id_edit'";

    if (mysqli_query($conn, $query_update)) header("Location: index.php?pesan=update_berhasil");
    else $error = "Gagal Update: " . mysqli_error($conn);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Nilai</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f6f9; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .form-control, .form-select { padding: 10px 15px; border-radius: 8px; border: 1px solid #dee2e6; }
        .input-group-text { background-color: #f8f9fa; border-radius: 8px 0 0 8px; }
    </style>
</head>
<body>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-warning py-3 rounded-top-4 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-pencil-fill me-2"></i> Edit Nilai Siswa</h5>
                    <span class="badge bg-white text-dark shadow-sm">ID: #<?php echo $id_edit; ?></span>
                </div>
                <div class="card-body p-4">
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Nama Siswa</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                                    <select name="nis" class="form-select" required>
                                        <?php 
                                        $sql_siswa = mysqli_query($conn, "SELECT * FROM siswa");
                                        while($s = mysqli_fetch_array($sql_siswa)){
                                            $selected = ($s['nis'] == $d['nis']) ? 'selected' : '';
                                            echo "<option value='".$s['nis']."' $selected>".$s['nama_siswa']."</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Mata Pelajaran</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-book"></i></span>
                                    <select name="kd_matpel" class="form-select" required>
                                        <?php 
                                        $sql_matpel = mysqli_query($conn, "SELECT * FROM matpel");
                                        while($m = mysqli_fetch_array($sql_matpel)){
                                            $selected = ($m['kd_matpel'] == $d['kd_matpel']) ? 'selected' : '';
                                            echo "<option value='".$m['kd_matpel']."' $selected>".$m['nama_matpel']."</option>";
                                        }
                                        ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-12 my-2"><hr class="text-muted opacity-25"></div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Nilai Pengetahuan (P)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-file-earmark-text"></i></span>
                                    <input type="number" step="0.01" name="nilai_p" class="form-control" value="<?php echo $d['nilai_p']; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Nilai Keterampilan (K)</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-gear"></i></span>
                                    <input type="number" step="0.01" name="nilai_k" class="form-control" value="<?php echo $d['nilai_k']; ?>" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Semester</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                    <select name="semester" class="form-select">
                                        <option value="Ganjil" <?php echo ($d['semester'] == 'Ganjil') ? 'selected' : ''; ?>>Ganjil</option>
                                        <option value="Genap" <?php echo ($d['semester'] == 'Genap') ? 'selected' : ''; ?>>Genap</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-muted">Tahun Pelajaran</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-clock-history"></i></span>
                                    <input type="text" name="tapel" class="form-control" value="<?php echo $d['tapel']; ?>" required>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="index.php" class="btn btn-light border px-4">Batal</a>
                            <button type="submit" name="update" class="btn btn-warning px-4 fw-bold">
                                <i class="bi bi-check-lg me-2"></i>Update Data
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