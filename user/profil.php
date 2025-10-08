<?php
session_start();
include '../config/database.php';
$username = $_SESSION['username'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($query);
?>
<div class="card p-4 shadow-sm text-center">
    <img src="assets/img/default.png" width="100" height="100" class="rounded-circle mb-3">
    <h4><?= htmlspecialchars($user['nama_lengkap']); ?></h4>
    <p class="text-muted">@<?= htmlspecialchars($user['username']); ?></p>
    <p><span class="badge bg-primary"><?= htmlspecialchars($user['role']); ?></span></p>
</div>
