<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

$nama = $_SESSION['nama_lengkap'];
$role = $_SESSION['role'];
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard User</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 240px;
            height: 100vh;
            background-color: #1a3b5d;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar .logo {
            text-align: center;
            padding: 25px 10px;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        .sidebar .logo img {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            border: 2px solid white;
            margin-bottom: 8px;
        }

        .sidebar .logo h4 {
            font-size: 16px;
            color: #fff;
        }

        .sidebar a {
            color: #dce3ec;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            transition: 0.3s;
            font-size: 15px;
        }

        .sidebar a:hover, .sidebar a.active {
            background-color: #2c5078;
            color: #fff;
        }

        .sidebar i {
            margin-right: 10px;
        }

        /* Navbar */
        .navbar {
            margin-left: 240px;
            background-color: #ffffff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .navbar h5 {
            color: #1a3b5d;
            margin: 0;
        }

        .navbar .btn-logout {
            background-color: #dc3545;
            color: #fff;
            border-radius: 8px;
            border: none;
            padding: 8px 15px;
            transition: 0.3s;
        }

        .navbar .btn-logout:hover {
            background-color: #b02a37;
        }

        /* Main content */
        .content {
            margin-left: 240px;
            padding: 30px;
            min-height: calc(100vh - 100px);
        }

        .card-dashboard {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            padding: 25px;
            text-align: center;
            transition: 0.3s;
        }

        .card-dashboard:hover {
            transform: translateY(-5px);
        }

        .card-dashboard i {
            font-size: 35px;
            color: #1a3b5d;
            margin-bottom: 10px;
        }

        footer {
            margin-left: 240px;
            text-align: center;
            padding: 15px;
            color: #6c757d;
            background-color: #f8f9fa;
            border-top: 1px solid #ddd;
        }

        /* Animasi transisi */
        .fade {
            opacity: 0;
            transition: opacity 0.4s ease-in-out;
        }
        .fade.show {
            opacity: 1;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="top">
            <div class="logo">
                <img src="../assets/img/logo.png" alt="Logo">
                <h4>User Panel</h4>
            </div>
            <div class="menu">
                <a href="#" class="active" onclick="loadPage('dashboard.php', this)"><i class="bi bi-house-door-fill"></i> Dashboard</a>
                <a href="#" onclick="loadPage('profil.php', this)"><i class="bi bi-person-lines-fill"></i> Profil</a>
                <a href="#" onclick="loadPage('aktivitas.php', this)"><i class="bi bi-clipboard-data"></i> Aktivitas</a>
                <a href="#" onclick="loadPage('laporan.php', this)"><i class="bi bi-file-earmark-text"></i> Laporan</a>
                <a href="#" onclick="loadPage('pengaturan.php', this)"><i class="bi bi-gear"></i> Pengaturan</a>
            </div>
        </div>
        <div class="bottom text-center mb-3">
            <a href="../logout.php" class="btn btn-sm btn-danger px-3 py-1"><i class="bi bi-box-arrow-right"></i> Logout</a>
        </div>
    </div>

    <!-- Navbar -->
    <div class="navbar">
        <h5>Selamat datang, <?php echo $nama; ?>!</h5>
        <button onclick="location.href='../logout.php'" class="btn-logout">
            <i class="bi bi-box-arrow-right"></i> Keluar
        </button>
    </div>

    <!-- Konten -->
    <div class="content" id="content">
        <!-- Konten dinamis akan muncul di sini -->
    </div>

    <!-- Footer -->
    <footer>
        © 2025 Sistem Informasi Multi User | Dibuat oleh Ilyas Putra Karomah
    </footer>

    <script>
        // Fungsi AJAX load halaman
        function loadPage(page, element) {
            const content = document.getElementById('content');
            const links = document.querySelectorAll('.sidebar .menu a');

            // Hapus active state dari semua link
            links.forEach(link => link.classList.remove('active'));

            // Tambahkan active ke link yang diklik
            element.classList.add('active');

            // Animasi fade
            content.classList.remove('show');
            content.classList.add('fade');

            fetch(page)
                .then(response => response.text())
                .then(data => {
                    content.innerHTML = data;
                    setTimeout(() => {
                        content.classList.add('show');
                    }, 50);
                })
                .catch(() => {
                    content.innerHTML = "<div class='alert alert-danger'>Gagal memuat halaman.</div>";
                });
        }

        // Load dashboard pertama kali
        window.onload = function() {
            loadPage('dashboard.php', document.querySelector('.sidebar .menu a.active'));
        };
    </script>

</body>
</html>
