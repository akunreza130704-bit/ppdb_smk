<?php
session_start();
include '../config/database.php';

// Cek login admin
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.php");
    exit;
}

$id = $_GET['id'] ?? 0;

// Ambil data pendaftar
$data = mysqli_query($conn, "SELECT * FROM pendaftar WHERE id_pendaftar='$id'");
$d = mysqli_fetch_assoc($data);

// Jika tombol submit ditekan
if (isset($_POST['update'])) {
    $status = $_POST['status'];

    mysqli_query($conn, "UPDATE pendaftar SET status='$status' WHERE id_pendaftar='$id'");

    header("Location: data_pendaftar.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Pendaftar</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
        }
        .container {
            max-width: 500px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        a {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #555;
        }
        form label {
            font-weight: bold;
        }
        select, button {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            font-size: 16px;
        }
        button {
            background-color: #28a745;
            color: white;
            border: none;
            cursor: pointer;
            margin-top: 20px;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Verifikasi Pendaftar</h2>
    <a href="data_pendaftar.php">⬅ Kembali</a>

    <form method="POST">
        <label>Status Pendaftaran:</label>
        <select name="status" required>
            <option value="0" <?= ($d['status'] == 0 ? 'selected' : '') ?>>Belum Diverifikasi</option>
            <option value="1" <?= ($d['status'] == 1 ? 'selected' : '') ?>>Lulus</option>
            <option value="2" <?= ($d['status'] == 2 ? 'selected' : '') ?>>Tidak Lulus</option>
        </select>

        <button type="submit" name="update">Simpan Perubahan</button>
    </form>
</div>

</body>
</html>
