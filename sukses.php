<?php 
include '../includes/header.php'; 
include '../config/database.php';

// ambil nomor dari URL
$no_pendaftaran = $_GET['no'];

// ambil data pendaftar
$query = mysqli_query($conn, "SELECT * FROM pendaftar WHERE no_pendaftaran='$no_pendaftaran'");
$data = mysqli_fetch_assoc($query);
?>

<div class="container mt-5 text-center">
    <h2>Pendaftaran Berhasil!</h2>
    <p class="lead">Terima kasih, data Anda berhasil disimpan.</p>

    <div class="card mx-auto" style="max-width: 450px;">
        <div class="card-body">
            <h4>No. Pendaftaran Anda:</h4>
            <h2 class="text-primary"><?php echo $no_pendaftaran; ?></h2>

            <hr>

            <h5>Nama Pendaftar:</h5>
            <p><?php echo $data['nama_lengkap']; ?></p>

            <a href="cetak.php?no=<?php echo $no_pendaftaran; ?>" 
               class="btn btn-success mt-3" target="_blank">
               Cetak Bukti Pendaftaran
            </a>

            <br><br>

            <a href="../index.php" class="btn btn-secondary mt-2">Kembali ke Beranda</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
