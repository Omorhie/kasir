<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/Database.php';
$db = Database::getInstance()->getConnection();

// Ambil semua penjualan
$penjualan = $db->query("SELECT p.*, pl.NamaPelanggan 
                         FROM penjualan p 
                         LEFT JOIN pelanggan pl ON p.PelangganID = pl.PelangganID 
                         ORDER BY p.TanggalPenjualan DESC");

$logProduk = $db->query("SELECT * FROM log_produk ORDER BY Waktu DESC");

// tentukan dashboard
$dashboard = ($_SESSION['user']['role'] === 'admin') ? '../admin/dashboard.php' : '../petugas/dashboard.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="../assets/logo.png">

    <meta charset="UTF-8">
    <title>Riwayat Penjualan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f8f9fa;
        }
        /* Navbar */
header {
    background: #4B70F5;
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
    color: white;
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
    color: #4B70F5;
}
        .container {
            max-width: 1100px;
            margin: 20px auto;
            padding: 0 20px;
        }
        h1, h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            transition: all 300ms;
        }

        table:hover{
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        th, td {
            border: 1px solid #eee;
            padding: 10px 12px;
            text-align: left;
            font-size: 14px;
            padding: 12px;
        }
        th {
            background: #4B70F5;
            color: #fff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        tr:nth-child(even) {
            background: #f4faff;
        }
        tr:hover {
            background: #eaf7fc;
            transition: 0.3s;
        }
        .btn {
            padding: 6px 12px;
            background: #4B70F5;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 13px;
            transition: all 0.3s ease;
            display: inline-block;
        }
        .btn:hover {
            background: #415dc3ff;
            box-shadow: 0 3px 8px rgba(61,194,236,0.4);
        }
        .section {
            margin-bottom: 40px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Kelola Riwayat</h1>
        <?php
        $dashboard = ($_SESSION['user']['role'] === 'admin') ? 'dashboard.php' : '../petugas/dashboard.php';
        ?>
        <a href="<?= $dashboard ?>">Dashboard</a>
    </header>

    <div class="container">
        <div class="section">
            <h1>Riwayat Penjualan</h1>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Total Harga</th>
                    <th>Aksi</th>
                </tr>
                <?php while($row = $penjualan->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['PenjualanID'] ?></td>
                    <td><?= $row['TanggalPenjualan'] ?></td>
                    <td><?= $row['NamaPelanggan'] ?? '-' ?></td>
                    <td>Rp <?= number_format($row['TotalHarga'],0,",",".") ?></td>
                    <td><a class="btn" href="struk.php?id=<?= $row['PenjualanID'] ?>">Lihat Struk</a></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <div class="section">
            <h2>Riwayat Aktivitas Barang</h2>
            <table>
                <tr>
                    <th>ID Log</th>
                    <th>ProdukID</th>
                    <th>Nama Produk</th>
                    <th>Aksi</th>
                    <th>Waktu</th>
                    <th>User</th>
                </tr>
                <?php while($log = $logProduk->fetch_assoc()): ?>
                <tr>
                    <td><?= $log['LogID'] ?></td>
                    <td><?= $log['ProdukID'] ?></td>
                    <td><?= $log['NamaProduk'] ?></td>
                    <td><?= $log['Aksi'] ?></td>
                    <td><?= $log['Waktu'] ?></td>
                    <td><?= $log['User'] ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>
