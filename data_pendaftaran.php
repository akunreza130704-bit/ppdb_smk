<?php
session_start();
include '../config/database.php';

// Cek login admin
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Pendaftar PPDB</title>

<style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #f5f7fb;
    }

    /* HEADER */
    .header {
        background: #1d3557;
        color: white;
        padding: 20px;
        font-size: 22px;
        font-weight: bold;
    }

    .container {
        padding: 30px;
    }

    a.back {
        display: inline-block;
        margin-bottom: 20px;
        background: #457b9d;
        padding: 10px 15px;
        color: white;
        text-decoration: none;
        border-radius: 6px;
    }

    a.back:hover {
        background: #1d3557;
    }

    /* TABLE */
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    th {
        background: #1d3557;
        color: white;
        padding: 12px;
        text-align: left;
    }

    td {
        padding: 12px;
        border-bottom: 1px solid #ddd;
    }

    tr:hover {
        background: #f1f1f1;
    }

    .status-belum {
        color: #e76f51;
        font-weight: bold;
    }

    .status-lulus {
        color: #2a9d8f;
        font-weight: bold;
    }

    .status-tidak {
        color: #e63946;
        font-weight: bold;
    }

    /* BUTTON LINKS */
    .btn {
        padding: 6px 10px;
        border-radius: 5px;
        text-decoration: none;
        color: white;
        font-size: 14px;
    }

    .detail {
        background: #1d3557;
    }

    .detail:hover {
        background: #274b7a;
    }

    .verif {
        background: #2a9d8f;
    }

    .verif:hover {
        background: #21867c;
    }

</style>

</head>
<body>

<div class="header">📄 Data Pendaftar PPDB</div>

<div class="container">

    <a href="dashboard_admin.php" class="back">⬅ Kembali ke Dashboard</a>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Lengkap</th>
            <th>NISN</th>
            <th>Sekolah Asal</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        $data = mysqli_query($conn, "SELECT * FROM pendaftar ORDER BY id DESC");
        while ($d = mysqli_fetch_assoc($data)) {
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['nama_lengkap']; ?></td>
            <td><?= $d['nisn']; ?></td>
            <td><?= $d['nama_sekolah']; ?></td>

            <td>
                <?php 
                    if ($d['status'] == 0) echo "<span class='status-belum'>Belum Diverifikasi</span>";
                    else if ($d['status'] == 1) echo "<span class='status-lusus'>Lulus</span>";
                    else if ($d['status'] == 2) echo "<span class='status-tidak'>Tidak Lulus</span>";
                ?>
            </td>

            <td>
                <a class="btn detail" href="detail.php?id=<?= $d['id']; ?>">Detail</a>
                <a class="btn verif" href="verifikasi.php?id=<?= $d['id']; ?>">Verifikasi</a>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>

</body>
</html>
