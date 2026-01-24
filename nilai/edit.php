<?php 
include '../config/koneksi.php';

// 1. AMBIL ID DARI URL
if (!isset($_GET['kd_nilai'])) {
    header("Location: index.php");
    exit;
}

$id_edit = $_GET['kd_nilai'];

// 2. AMBIL DATA LAMA UNTUK DITAMPILKAN DI FORM
$ambil_data = mysqli_query($conn, "SELECT * FROM nilai WHERE kd_nilai = '$id_edit'");
$d = mysqli_fetch_array($ambil_data);

// Jika data tidak ditemukan
if (!$d) {
    echo "Data tidak ditemukan!";
    exit;
}

// 3. LOGIKA UPDATE SAAT TOMBOL DIKLIK
if (isset($_POST['update'])) {
    $nis        = $_POST['nis'];
    $kd_matpel  = $_POST['kd_matpel'];
    $nilai_p    = $_POST['nilai_p'];
    $nilai_k    = $_POST['nilai_k'];
    $semester   = $_POST['semester'];
    $tapel      = mysqli_real_escape_string($conn, $_POST['tapel']);

    $query_update = "UPDATE nilai SET 
        nis         = '$nis', 
        kd_matpel   = '$kd_matpel', 
        nilai_p     = '$nilai_p', 
        nilai_k     = '$nilai_k', 
        semester    = '$semester', 
        tapel       = '$tapel' 
        WHERE kd_nilai = '$id_edit'";

    if (mysqli_query($conn, $query_update)) {
        header("Location: index.php?pesan=update_berhasil");
    } else {
        $error = "Gagal Update: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Nilai Siswa</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card mx-auto shadow-sm" style="max-width: 700px;">
        <div class="card-header bg-warning d-flex justify-content-between align-items-center">
            <h5 class="mb-0 text-dark fw-bold">Edit Nilai Siswa</h5>
            <small class="text-dark">ID Nilai: #<?php echo $id_edit; ?></small>
        </div>
        <div class="card-body">
            
            <?php if(isset($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Siswa</label>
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

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Mata Pelajaran</label>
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

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nilai Pengetahuan (P)</label>
                        <input type="number" step="0.01" name="nilai_p" class="form-control" value="<?php echo $d['nilai_p']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nilai Keterampilan (K)</label>
                        <input type="number" step="0.01" name="nilai_k" class="form-control" value="<?php echo $d['nilai_k']; ?>" required>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Semester</label>
                        <select name="semester" class="form-select">
                            <option value="Ganjil" <?php echo ($d['semester'] == 'Ganjil') ? 'selected' : ''; ?>>Ganjil</option>
                            <option value="Genap" <?php echo ($d['semester'] == 'Genap') ? 'selected' : ''; ?>>Genap</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Tahun Pelajaran (Tapel)</label>
                        <input type="text" name="tapel" class="form-control" value="<?php echo $d['tapel']; ?>" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between border-top pt-3">
                    <a href="index.php" class="btn btn-secondary px-4">Batal</a>
                    <button type="submit" name="update" class="btn btn-warning px-4 fw-bold">Update Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>