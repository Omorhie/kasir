<?php
session_start();
require_once "../config/Database.php";

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$db = Database::getInstance()->getConnection();

// Hitung statistik
$produk_count = $db->query("SELECT COUNT(*) AS total FROM produk WHERE Status = 'Aktif'")->fetch_assoc()['total'];
$pelanggan_count = $db->query("SELECT COUNT(*) AS total FROM pelanggan WHERE Status= 'Aktif'")->fetch_assoc()['total'];
$transaksi_count = $db->query("SELECT COUNT(*) AS total FROM penjualan")->fetch_assoc()['total'];

$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="icon" type="image/png" href="../assets/logo.png">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f9fb;
            color: #333;
            transition: background 0.5s, color 0.5s;
        }
        header {
            background: #3DC2EC;
            color: white;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        header h1 {
            margin: 0;
            font-size: 22px;
        }
        header a {
            text-decoration: none;
            color: white;
            background: rgba(255,255,255,0.2);
            padding: 8px 14px;
            border-radius: 6px;
            transition: 0.3s;
        }
        header a:hover {
            background: white;
            color: #3DC2EC;
        }
        .notification {
            background: #dff6fd;
            color: #007ea7;
            padding: 12px 20px;
            border-left: 4px solid #3DC2EC;
            margin: 20px 40px 10px;
            border-radius: 8px;
            animation: fadeIn 0.8s ease;
        }
        .time-box {
            margin: 0 40px 20px;
            font-size: 15px;
            color: #555;
            text-align: right;
            animation: fadeIn 1.2s ease;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            padding: 20px 40px;
        }
        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.15);
        }
        .stat-card h2 {
            margin: 0;
            font-size: 32px;
            color: #3DC2EC;
            transition: color 0.4s;
        }
        .stat-card p {
            margin: 8px 0 0;
            font-size: 15px;
            color: #555;
        }
        .chart-card {
            background: white;
            border-radius: 14px;
            margin: 30px 40px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            animation: fadeInUp 0.8s ease;
        }
        .chart-card h3 {
            margin-bottom: 15px;
            color: #3DC2EC;
            text-align: center;
        }
        .container {
            padding: 20px 40px 60px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
        }
        .card {
            background: white;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            padding: 30px 20px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
            animation: fadeInUp 1s ease;
        }
        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        .card h3 {
            margin-bottom: 15px;
            color: #3DC2EC;
        }
        .card a {
            display: inline-block;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 8px;
            background: #3DC2EC;
            border: 2px solid #3DC2EC;
            color: white;
            font-weight: bold;
            font-size: 15px;
            position: relative;
            overflow: hidden;
            transition: color 0.3s ease, background 0.3s ease;
        }
        .card a::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: white;
            transition: left 0.4s ease;
            z-index: 0;
        }
        .card a:hover::before {
            left: 0;
        }
        .card a span {
            position: relative;
            z-index: 1;
            transition: color 0.3s ease;
        }
        .card a:hover span {
            color: #3DC2EC;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <header>
        <h1>Dashboard Admin</h1>
        <a href="../auth/logout.php">Logout</a>
    </header>

    <div class="notification">
        👋 Halo, <?= htmlspecialchars($user['username']) ?>! Selamat datang di Dashboard Admin.
    </div>

    <div class="time-box" id="timeBox"></div>

    <!-- Statistik -->
    <div class="stats">
        <div class="stat-card">
            <h2><?= $produk_count ?></h2>
            <p>Produk</p>
        </div>
        <div class="stat-card">
            <h2><?= $pelanggan_count ?></h2>
            <p>Pelanggan</p>
        </div>
        <div class="stat-card">
            <h2><?= $transaksi_count ?></h2>
            <p>Riwayat Transaksi</p>
        </div>
    </div>

    <!-- Menu -->
    <div class="container">
        <div class="card">
            <h3>Kelola Produk</h3>
            <a href="produk.php"><span>Masuk</span></a>
        </div>
        <div class="card">
            <h3>Kelola Pelanggan</h3>
            <a href="pelanggan.php"><span>Masuk</span></a>
        </div>
        <div class="card">
            <h3>Kelola Transaksi</h3>
            <a href="penjualan.php"><span>Masuk</span></a>
        </div>
        <div class="card">
            <h3>Riwayat</h3>
            <a href="riwayat.php"><span>Lihat</span></a>
        </div>
        <div class="card">
            <h3>Manajemen User</h3>
            <a href="register.php"><span>Masuk</span></a>
        </div>
    </div>

    <script>
    // Waktu real-time
    function updateTime() {
        const now = new Date();
        document.getElementById("timeBox").innerText =
            now.toLocaleString('id-ID', { weekday: 'long', hour: '2-digit', minute: '2-digit', second: '2-digit' });
    }
    setInterval(updateTime, 1000);
    updateTime();

    // Animasi angka naik
    document.querySelectorAll('.stat-card h2').forEach(el => {
        const target = +el.innerText;
        el.innerText = '0';
        let count = 0;
        const step = target / 60;
        const interval = setInterval(() => {
            count += step;
            if (count >= target) {
                el.innerText = target;
                clearInterval(interval);
            } else {
                el.innerText = Math.floor(count);
            }
        }, 20);
    });
    </script>
</body>
</html>
