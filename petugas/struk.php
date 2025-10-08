<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/Database.php';
$db = Database::getInstance()->getConnection();

$id = $_GET['id'];

// Ambil data penjualan
$penjualan = $db->query("SELECT p.*, pl.NamaPelanggan 
                         FROM penjualan p 
                         LEFT JOIN pelanggan pl ON p.PelangganID = pl.PelangganID 
                         WHERE PenjualanID=$id")->fetch_assoc();

// Ambil detail produk
$detail = $db->query("SELECT d.*, pr.NamaProduk, pr.Harga 
                      FROM detailpenjualan d 
                      JOIN produk pr ON d.ProdukID = pr.ProdukID 
                      WHERE d.PenjualanID=$id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="../assets/logo.png">

    <meta charset="UTF-8">
    <title>Struk Transaksi</title>
    <style>
        body { font-family: monospace; width: 350px; margin: auto; }
        h2, h3 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        td { padding: 4px; }
        .total { font-weight: bold; }
        .center { text-align: center; margin-top: 20px; }
        button { padding: 6px 12px; margin: 5px; }
    </style>
</head>
<body onload="window.print()">
    <h2>Struk Kasir</h2>
    <h3>Toko Sederhana</h3>
    <hr>
    <p>
        Tanggal : <?= htmlspecialchars($penjualan['TanggalPenjualan']) ?><br>
        Pelanggan : <?= htmlspecialchars($penjualan['NamaPelanggan'] ?? '-') ?><br>
        Petugas : <?= htmlspecialchars($_SESSION['user']['username']) ?>
    </p>
    <hr>
    <table>
        <?php while($row = $detail->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['NamaProduk']) ?> x<?= (int)$row['JumlahProduk'] ?></td>
            <td style="text-align:right"><?= number_format($row['Subtotal'],0,",",".") ?></td>
        </tr>
        <?php endwhile; ?>
        <tr class="total">
            <td>Total</td>
            <td style="text-align:right"><?= number_format($penjualan['TotalHarga'],0,",",".") ?></td>
        </tr>
    </table>
    <hr>
    <p class="center">Terima Kasih 🙏</p>
    <div class="center">
        <?php
        $dashboard = ($_SESSION['user']['role'] === 'admin') ? '../admin/dashboard.php' : '../petugas/dashboard.php';
        ?>
        <a href="<?= $dashboard ?>"><button>Kembali ke Dashboard</button></a>
        <a href="penjualan.php"><button>Transaksi Baru</button></a>
    </div>
</body>
</html>
