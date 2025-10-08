<?php
session_start();
if ($_SESSION['role'] != 'petugas') {
    header("Location: ../login.php");
    exit;
}
?>
<h2>Halo <?=$_SESSION['nama_lengkap']?> (Petugas)</h2>
<a href="../logout.php">Logout</a>
