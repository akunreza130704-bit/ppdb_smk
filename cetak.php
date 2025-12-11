<?php
include '../config/database.php';

$no = $_GET['no'];

$q = mysqli_query($conn, "SELECT p.*, o.*, b.* 
                          FROM pendaftar p
                          LEFT JOIN orang_tua o ON p.id = o.id_orangtua
                          LEFT JOIN berkas b ON p.id = b.id_berkas
                          WHERE p.no_pendaftaran='$no'");
$d = mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bukti Pendaftaran - <?php echo $no; ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
        }
        .box {
            border: 2px solid #000;
            padding: 20px;
        }
        h2, h3 {
            text-align: center;
        }
        table {
            width: 100%;
            margin-top: 15px;
        }
        table td {
            padding: 6px;
            vertical-align: top;
        }
        hr {
            border: 1px solid #000;
        }
        .print-btn {
            margin-bottom: 20px;
        }
        @media print {
            .print-btn { display: none; }
        }
    </style>
</head>
<body>

<button class="print-btn" onclick="window.print()">🖨 Cetak / Save as PDF</button>

<div class="box">
    <h2>BUKTI PENDAFTARAN PPDB</h2>
    <h3>SMK TARUNA SWASTA</h3>
    <hr>

    <h3>No. Pendaftaran: <strong><?php echo $no; ?></strong></h3>

    <table>
        <tr>
            <td><strong>Nama Lengkap</strong></td>
            <td>: <?php echo $d['nama_lengkap']; ?></td>
        </tr>
        <tr>
            <td><strong>NISN</strong></td>
            <td>: <?php echo $d['nisn']; ?></td>
        </tr>
        <tr>
            <td><strong>Jenis Kelamin</strong></td>
            <td>: <?php echo ($d['jenis_kelamin'] == 'L') ? 'Laki-laki' : 'Perempuan'; ?></td>
        </tr>
        <tr>
            <td><strong>TTL</strong></td>
            <td>: <?php echo $d['tempat_lahir']." / ".$d['tanggal_lahir']; ?></td>
        </tr>
        <tr>
            <td><strong>Agama</strong></td>
            <td>: <?php echo $d['agama']; ?></td>
        </tr>
        <tr>
            <td><strong>Asal Sekolah</strong></td>
            <td>: <?php echo $d['nama_sekolah']; ?></td>
        </tr>
        <tr>
            <td><strong>Alamat</strong></td>
            <td>: <?php echo $d['alamat']; ?></td>
        </tr>
        <tr>
            <td><strong>No HP</strong></td>
            <td>: <?php echo $d['no_hp']; ?></td>
        </tr>
    </table>

    <hr>

    <h3>DATA ORANG TUA</h3>
    <table>
        <tr>
            <td><strong>Nama Ayah</strong></td>
            <td>: <?php echo $d['nama_ayah']; ?></td>
        </tr>
        <tr>
            <td><strong>Pekerjaan Ayah</strong></td>
            <td>: <?php echo $d['pekerjaan_ayah']; ?></td>
        </tr>
        <tr>
            <td><strong>Nama Ibu</strong></td>
            <td>: <?php echo $d['nama_ibu']; ?></td>
        </tr>
        <tr>
            <td><strong>Pekerjaan Ibu</strong></td>
            <td>: <?php echo $d['pekerjaan_ibu']; ?></td>
        </tr>
        <tr>
            <td><strong>No HP Orang Tua</strong></td>
            <td>: <?php echo $d['no_hp_ortu']; ?></td>
        </tr>
    </table>

    <hr>

    <p><i>Simbolis, tanda bukti ini harus dibawa saat verifikasi berkas ke sekolah.</i></p>
</div>

</body>
</html>
