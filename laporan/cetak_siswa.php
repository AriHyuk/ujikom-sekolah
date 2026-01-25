<?php 
include "../config/koneksi.php";

$kd = $_GET['kd_kompetensi'];
$tahun = $_GET['tahun_kop'];

// Ambil Nama Jurusan untuk Header
$q_jurusan = mysqli_query($conn, "SELECT nama_kompetensi FROM kompetensi WHERE kd_kompetensi='$kd'");
$d_jurusan = mysqli_fetch_assoc($q_jurusan);

// Query Siswa Sesuai DB Kamu (nis, nama_siswa, alamat, dll)
$query = mysqli_query($conn, "SELECT * FROM siswa WHERE kd_kompetensi='$kd' ORDER BY nama_siswa ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Siswa</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid black; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid black; padding: 6px; }
        th { background-color: #eee; }
        @media print { @page { margin: 1cm; } }
    </style>
</head>
<body onload="window.print()">

    <div class="header">
        <h3 style="margin:0">LAPORAN DATA SISWA</h3>
        <h4 style="margin:5px 0">SMK TEKNOLOGI DIGITAL</h4>
        <small>Kompetensi Keahlian: <?= $d_jurusan['nama_kompetensi'] ?> | Tahun: <?= $tahun ?></small>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">NIS</th>
                <th>Nama Lengkap</th>
                <th>L/P</th>
                <th>Tempat, Tgl Lahir</th>
                <th>Alamat</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            while($d = mysqli_fetch_assoc($query)){ 
                // DB kamu sepertinya tidak ada kolom Jenis Kelamin (jenkel) di tabel siswa? 
                // Kalau ada di 'siswa', tambahkan $d['jenkel']. Kalau tidak, hapus kolom L/P.
                // Asumsi: Di gambar tabel siswa tidak terlihat 'jenkel', tapi biasanya ada. 
                // Saya kosongkan dulu isinya.
                $jenkel = isset($d['jenkel']) ? $d['jenkel'] : '-'; 
            ?>
            <tr>
                <td align="center"><?= $no++; ?></td>
                <td align="center"><?= $d['nis']; ?></td>
                <td><?= $d['nama_siswa']; ?></td>
                <td align="center"><?= $jenkel; ?></td>
                <td><?= $d['tempat_lahir'] ?>, <?= date('d-m-Y', strtotime($d['tgl_lahir'])) ?></td>
                <td><?= $d['alamat']; ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <div style="float: right; margin-top: 30px; text-align: center; width: 200px;">
        <p>Mengetahui,<br>Kepala Sekolah</p>
        <br><br><br>
        <p>___________________</p>
    </div>

</body>
</html>