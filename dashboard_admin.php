<?php
session_start();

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
    <title>Dashboard Admin PPDB</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f7fb;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            width: 240px;
            height: 100vh;
            background: #1d3557;
            color: #fff;
            padding: 20px 0;
        }

        .sidebar .brand {
            text-align: center;
        }

        .sidebar .brand img {
            width: 70px;
            margin-bottom: 10px;
        }

        .sidebar .brand h2 {
            margin: 0;
            font-size: 22px;
            font-weight: bold;
        }

        .menu {
            list-style: none;
            padding: 0;
            margin-top: 30px;
        }

        .menu li {
            margin: 15px 0;
        }

        .menu a {
            text-decoration: none;
            color: #fff;
            padding: 12px 20px;
            display: block;
            transition: 0.2s;
        }

        .menu a:hover {
            background: #457b9d;
        }

        .logout {
            background: #e63946;
            border-radius: 5px;
        }

        .logout:hover {
            background: #cc2e3d;
        }

        /* CONTENT */
        .content {
            margin-left: 240px;
            padding: 30px;
        }

        header h1 {
            margin: 0;
            font-size: 28px;
            color: #1d3557;
        }

        header p {
            color: #333;
        }

        /* CARDS */
        .cards {
            display: flex;
            gap: 20px;
            margin-top: 30px;
        }

        .card {
            background: white;
            width: 250px;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-5px);
        }
    </style>

</head>
<body>

<div class="sidebar">
    <div class="brand">
        <img src="../assets/img/logo.jpeg" alt="Logo">
        <h2>PPDB SMK</h2>
    </div>

    <ul class="menu">
        <li><a href="data_pendaftaran.php">📄 Data Pendaftar</a></li>
        <li><a href="verifikasi.php">✔️ Verifikasi</a></li>
        <li><a href="pengumuman.php">📢 Pengumuman</a></li>
        <li><a href="logout.php" class="logout">🚪 Logout</a></li>
    </ul>
</div>

<div class="content">
    <header>
        <h1>Dashboard Admin</h1>
        <p>Halo, <strong><?php echo $_SESSION['admin']; ?></strong> 👋</p>
    </header>

    <div class="cards">
        <div class="card">
            <h3>📄 Data Pendaftar</h3>
            <p>Kelola seluruh pendaftar PPDB.</p>
        </div>

        <div class="card">
            <h3>✔️ Verifikasi</h3>
            <p>Periksa dan validasi berkas pendaftar.</p>
        </div>

        <div class="card">
            <h3>📢 Pengumuman</h3>
            <p>Buat & kelola pengumuman hasil seleksi.</p>
        </div>
    </div>
</div>

</body>
</html>
