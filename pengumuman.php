<?php
include '../config/database.php';

$hasil = "";
$data = null;

if (isset($_POST['cek'])) {
    $nisn = $_POST['nisn'];

    $query = mysqli_query($conn, "SELECT * FROM pendaftar WHERE nisn='$nisn'");
    
    if (mysqli_num_rows($query) > 0) {
        $data = mysqli_fetch_assoc($query);

        if ($data['status'] == 0) {
            $hasil = "Status: BELUM DIVERIFIKASI";
        } elseif ($data['status'] == 1) {
            $hasil = "SELAMAT! Anda DINYATAKAN LULUS.";
        } else {
            $hasil = "Maaf, Anda dinyatakan TIDAK LULUS.";
        }
    } else {
        $hasil = "NISN tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pengumuman Kelulusan PPDB</title>
</head>
<body>

<h2>Cek Pengumuman Kelulusan PPDB SMK Taruna Swasta</h2>

<form method="POST">
    <label>Masukkan NISN:</label><br>
    <input type="text" name="nisn" required><br><br>

    <button type="submit" name="cek">Cek Kelulusan</button>
</form>

<br>

<h3><?= $hasil ?></h3>

<?php if ($data != null) { ?>

<?php if ($data['status'] == 1) { ?>
    <p>Nama: <strong><?= $data['nama_lengkap']; ?></strong></p>
    <p>Sekolah Asal: <?= $data['nama_sekolah']; ?></p>
    <p>Silakan cetak bukti kelulusan di sekolah.</p>
<?php } ?>

<?php } ?>

</body>
</html>
