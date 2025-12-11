<?php
session_start();
include '../config/database.php';

// Cek login admin
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data pendaftar
$data = mysqli_query($conn, "SELECT * FROM pendaftar WHERE id_pendaftar='$id'");
$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Detail Pendaftar</title>
</head>
<body>

<h2>Detail Pendaftar PPDB</h2>
<a href="data_pendaftar.php">⬅ Kembali</a>
<br><br>

<table border="0" cellpadding="7">
    <tr><td><strong>Nama Lengkap</strong></td><td>: <?= $d['nama_lengkap']; ?></td></tr>
    <tr><td><strong>NISN</strong></td><td>: <?= $d['nisn']; ?></td></tr>
    <tr><td><strong>Tempat Lahir</strong></td><td>: <?= $d['tempat_lahir']; ?></td></tr>
    <tr><td><strong>Tanggal Lahir</strong></td><td>: <?= $d['tanggal_lahir']; ?></td></tr>
    <tr><td><strong>Jenis Kelamin</strong></td><td>: <?= $d['jenis_kelamin']; ?></td></tr>
    <tr><td><strong>Alamat</strong></td><td>: <?= $d['alamat']; ?></td></tr>

    <tr><td><strong>Asal Sekolah</strong></td><td>: <?= $d['nama_sekolah']; ?></td></tr>
    <tr><td><strong>Alamat Sekolah</strong></td><td>: <?= $d['alamat_sekolah']; ?></td></tr>

    <tr>
        <td><strong>Foto</strong></td>
        <td><img src="uploads/<?= $d['foto']; ?>" width="150"></td>
    </tr>

    <tr>
        <td><strong>Ijazah (PDF)</strong></td>
        <td><a href="uploads/<?= $d['ijazah']; ?>" target="_blank">Lihat Ijazah</a></td>
    </tr>

    <tr>
        <td><strong>Status</strong></td>
        <td>
            <?php 
                if ($d['status'] == 0) echo "Belum Diverifikasi";
                else if ($d['status'] == 1) echo "Lulus";
                else if ($d['status'] == 2) echo "Tidak Lulus";
            ?>
        </td>
    </tr>
</table>

<br>
<a href="verifikasi.php?id=<?= $d['id_pendaftar']; ?>">➡ Verifikasi Pendaftar</a>

</body>
</html>
