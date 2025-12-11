<?php
include '../config/database.php';

// =======================
// 1. GENERATE NO PENDAFTARAN
// =======================
$no_pendaftaran = "PPDB-" . time(); // Contoh: PPDB-1733920000

// =======================
// 2. AMBIL DATA DARI FORM
// =======================
$nama_lengkap   = $_POST['nama_lengkap'];
$nik            = $_POST['nisn'];
$jenis_kelamin  = $_POST['jenis_kelamin'];
$tempat_lahir   = $_POST['tempat_lahir'];
$tanggal_lahir  = $_POST['tanggal_lahir'];
$agama          = $_POST['agama'];
$alamat         = $_POST['alamat'];
$asal_sekolah   = $_POST['nama_sekolah'];
$no_hp          = $_POST['no_hp'];

$nama_ayah      = $_POST['nama_ayah'];
$pekerjaan_ayah = $_POST['pekerjaan_ayah'];
$nama_ibu       = $_POST['nama_ibu'];
$pekerjaan_ibu  = $_POST['pekerjaan_ibu'];
$no_hp_ortu     = $_POST['no_hp_ortu'];

// =======================
// 3. HANDLE UPLOAD FILE
// =======================
$folder_foto   = "../uploads/foto/";
$folder_kk     = "../uploads/kk/";
$folder_ijazah = "../uploads/ijazah/";
$folder_raport = "../uploads/raport/";

$foto   = $folder_foto . basename($_FILES['foto']['name']);
$kk     = $folder_kk . basename($_FILES['kk']['name']);
$ijazah = $folder_ijazah . basename($_FILES['ijazah']['name']);
$raport = $folder_raport . basename($_FILES['raport']['name']);

move_uploaded_file($_FILES['foto']['tmp_name'], $foto);
move_uploaded_file($_FILES['kk']['tmp_name'], $kk);
move_uploaded_file($_FILES['ijazah']['tmp_name'], $ijazah);
move_uploaded_file($_FILES['raport']['tmp_name'], $raport);

// =======================
// 4. INSERT TABEL PENDAFTAR
// =======================
$query_pendaftar = "INSERT INTO pendaftar 
    (no_pendaftaran, nama_lengkap, nisn, jenis_kelamin, tempat_lahir, tanggal_lahir, agama, alamat, nama_sekolah, no_hp) 
    VALUES 
    ('$no_pendaftaran', '$nama_lengkap', '$nisn', '$jenis_kelamin', '$tempat_lahir', '$tanggal_lahir', '$agama', '$alamat', '$nama_sekolah', '$no_hp')";

mysqli_query($conn, $query_pendaftar);

// ambil id terakhir
$id_pendaftar = mysqli_insert_id($conn);

// =======================
// 5. INSERT TABEL ORANG TUA
// =======================
$query_orangtua = "INSERT INTO orang_tua 
    (id_orangtua, nama_ayah, pekerjaan_ayah, nama_ibu, pekerjaan_ibu, no_hp_ortu)
    VALUES
    ('$id_pendaftarortu', '$nama_ayah', '$pekerjaan_ayah', '$nama_ibu', '$pekerjaan_ibu', '$no_hp_ortu')";

mysqli_query($conn, $query_orangtua);

// =======================
// 6. INSERT TABEL BERKAS
// =======================
$query_berkas = "INSERT INTO berkas 
    (id_berkas, foto, kk, ijazah, raport)
    VALUES
    ('$id_pendaftarberkas', '$foto', '$kk', '$ijazah', '$raport')";

mysqli_query($conn, $query_berkas);

// =======================
// 7. INSERT STATUS PENDAFTARAN
// =======================
$query_status = "INSERT INTO pendaftar 
    (id_pendaftar, status_verifikasi, catatan)
    VALUES 
    ('$id_pendaftar', 'Belum', '')";

mysqli_query($conn, $query_status);

// =======================
// 8. REDIRECT KE HALAMAN SUKSES
// =======================
header("Location: sukses.php?no=$no_pendaftaran");
exit;
