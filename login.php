<?php
session_start();
include 'config/database.php';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];

        switch ($user['role']) {
            case 'admin':
                header("Location: admin/index.php");
                break;
            case 'petugas':
                header("Location: petugas/index.php");
                break;
            default:
                header("Location: user/index.php");
        }
    } else {
        echo "<script>alert('Username atau password salah!');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Sistem Multi User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #eef2f7, #dce3ec);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
        }

        .login-wrapper {
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.1);
            padding: 50px 40px;
            width: 420px;
            text-align: center;
            transition: all 0.3s ease;
        }

        .login-wrapper:hover {
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.15);
        }

        .login-wrapper img {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 20px;
            border: 3px solid #1a3b5d;
            box-shadow: 0 4px 12px rgba(26, 59, 93, 0.25);
        }

        .login-wrapper h2 {
            font-weight: 600;
            color: #1a3b5d;
            margin-bottom: 25px;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid #ccd6e0;
            margin-bottom: 15px;
            padding: 12px 15px;
            transition: 0.2s;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #1a3b5d;
        }

        .btn-login {
            background-color: #1a3b5d;
            color: white;
            font-weight: 500;
            border-radius: 10px;
            width: 100%;
            padding: 12px;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background-color: #2c5078;
            transform: translateY(-2px);
        }

        .login-footer {
            font-size: 14px;
            color: #6c757d;
            margin-top: 20px;
        }

        a {
            color: #1a3b5d;
            text-decoration: none;
            font-weight: 500;
        }

        a:hover {
            text-decoration: underline;
        }

        .company-name {
            font-size: 13px;
            color: #9aa5b1;
            margin-top: 15px;
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <!-- Ganti logo.png dengan logo perusahaan / institusi -->
        <img src="assets/img/logo.png" alt="Logo Perusahaan">
        <h2>Login Sistem Multi User</h2>

        <form method="post">
            <input type="text" name="username" class="form-control" placeholder="Masukkan Username" required>
            <input type="password" name="password" class="form-control" placeholder="Masukkan Password" required>
            <button type="submit" name="login" class="btn btn-login">Masuk</button>
        </form>

        <div class="login-footer">
            Belum punya akun? <a href="register.php">Daftar di sini</a>
        </div>

        <p class="company-name">© 2025 Sistem Informasi Perusahaan</p>
    </div>
</body>
</html>
