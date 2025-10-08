<?php
include 'config/database.php';

if (isset($_POST['register'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nama = $_POST['nama'];
    $role = $_POST['role'];

    $insert = mysqli_query($conn, "INSERT INTO users (username, password, nama_lengkap, role)
                                   VALUES ('$username', '$password', '$nama', '$role')");

    if ($insert) {
        echo "<script>alert('Registrasi berhasil!'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Gagal mendaftar!');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Akun</title>
</head>
<body>
<h2>Form Registrasi</h2>
<form method="post">
    <label>Nama Lengkap:</label><br>
    <input type="text" name="nama" required><br>
    <label>Username:</label><br>
    <input type="text" name="username" required><br>
    <label>Password:</label><br>
    <input type="password" name="password" required><br>
    <label>Role:</label><br>
    <select name="role" required>
        <option value="user">User</option>
        <option value="petugas">Petugas</option>
        <option value="admin">Admin</option>
    </select><br><br>
    <button type="submit" name="register">Daftar</button>
</form>
<p>Sudah punya akun? <a href="login.php">Login</a></p>
</body>
</html>
