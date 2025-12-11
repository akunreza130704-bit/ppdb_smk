<?php
session_start();
include '../config/database.php'; 

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username' AND password='$password'");
    $cek = mysqli_num_rows($query);

    if ($cek > 0) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard_admin.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Admin PPDB</title>

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #005bea, #00c6fb);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-box {
        background: white;
        width: 380px;
        padding: 30px 35px;
        border-radius: 14px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        text-align: center;
        animation: fadeIn .6s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .logo {
        width: 110px;
        margin-bottom: 10px;
    }

    h2 {
        margin: 0;
        font-weight: bold;
        color: #005bea;
        margin-bottom: 25px;
        font-size: 22px;
    }

    label {
        float: left;
        margin: 8px 0 5px;
        color: #333;
        font-weight: bold;
    }

    input {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 15px;
    }

    button {
        width: 100%;
        padding: 12px;
        background: #005bea;
        border: none;
        color: white;
        font-size: 16px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: bold;
    }

    button:hover {
        background: #0045b5;
    }

    .error {
        color: red;
        margin-bottom: 10px;
    }
</style>

</head>
<body>

<div class="login-box">

    <img src="../assets/img/logo.jpeg" class="logo" alt="Logo Sekolah">

    <h2>Login Admin PPDB</h2>

    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="login">MASUK</button>
    </form>
</div>

</body>
</html>
