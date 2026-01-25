<?php 
include "../config/koneksi.php";

$kd_matpel = $_GET['kd_matpel'];
$semester = $_GET['semester'];
$tapel = $_GET['tapel'];

// Ambil Detail Matpel
$q_mp = mysqli_query($conn, "SELECT * FROM matpel WHERE kd_matpel='$kd_matpel'");
$d_mp = mysqli_fetch_assoc($q_mp);

// Join Tabel Nilai -> Siswa -> Matpel
// Filter berdasarkan kd_matpel, semester, dan tapel
$query = "SELECT siswa.nis, siswa.nama_siswa, nilai.nilai_p, nilai.nilai_k 
          FROM nilai 
          JOIN siswa ON nilai.nis = siswa.nis 
          WHERE nilai.kd_matpel='$kd_matpel' 
          AND nilai.semester='$semester' 
          AND nilai.tapel='$tapel'
          ORDER BY siswa.nama_siswa ASC";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Rekap Nilai Siswa</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid black; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid black; padding: 8px; text-align: center; }
        td:nth-child(3) { text-align: left; } /* Nama Siswa Rata Kiri */
        th { background-color: #eee; }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h3 style="margin:0">DAFTAR NILAI SISWA (LEGER)</h3>
        <p style="margin:5px">Mata Pelajaran: <?= $d_mp['nama_matpel'] ?> | Semester: <?= $semester ?> | Tapel: <?= $tapel ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">NIS</th>
                <th width="30%">Nama Siswa</th>
                <th>Nilai (P)</th>
                <th>Nilai (K)</th>
                <th>Rata-rata</th>
                <th>Ket</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while($row = mysqli_fetch_assoc($result)){ 
                // Hitung Rata-rata P dan K
                $p = $row['nilai_p'];
                $k = $row['nilai_k'];
                $rata = ($p + $k) / 2;
                $ket = ($rata >= 75) ? "Tuntas" : "Remidi";
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $row['nis']; ?></td>
                <td><?= $row['nama_siswa']; ?></td>
                <td><?= $p; ?></td>
                <td><?= $k; ?></td>
                <td><b><?= number_format($rata, 1); ?></b></td>
                <td><?= $ket; ?></td>
            </tr>
            <?php } ?>

            <?php if(mysqli_num_rows($result) == 0) { ?>
                <tr>
                    <td colspan="7" style="padding: 20px;">
                        <i>Data nilai belum tersedia untuk filter ini.</i>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>

    <div style="float: right; margin-top: 30px; text-align: center; width: 200px;">
        <p>Guru Mata Pelajaran,</p>
        <br><br><br>
        <p>___________________</p>
    </div>

</body>
</html>