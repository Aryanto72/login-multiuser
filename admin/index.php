<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit;
}
?>
<h2>Selamat datang, <?=$_SESSION['nama_lengkap']?> (Admin)</h2>
<a href="../logout.php">Logout</a>
