<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/Database.php';

$db = Database::getInstance()->getConnection();

// ==================
// Ambil data pelanggan & produk
// ==================
$pelanggan = $db->query("SELECT * FROM pelanggan");
$produk    = $db->query("SELECT * FROM produk");

// ==================
// Jika transaksi disimpan
// ==================
if (isset($_POST['simpan'])) {
    $pelangganID = $_POST['pelanggan'];
    $tanggal     = date("Y-m-d");
    $totalHarga  = 0;

    // Buat transaksi baru di tabel penjualan
    $stmt = $db->prepare("INSERT INTO penjualan (TanggalPenjualan, TotalHarga, PelangganID) VALUES (?, 0, ?)");
    $stmt->bind_param("si", $tanggal, $pelangganID);
    $stmt->execute();
    $penjualanID = $stmt->insert_id;

    // Tambahkan detail produk
    foreach ($_POST['produk'] as $key => $produkID) {
        $jumlah = $_POST['jumlah'][$key];
        if ($jumlah > 0) {
            $qProduk = $db->query("SELECT * FROM produk WHERE ProdukID=$produkID")->fetch_assoc();
            $subtotal = $qProduk['Harga'] * $jumlah;
            $totalHarga += $subtotal;

            // Insert detail penjualan
            $stmt2 = $db->prepare("INSERT INTO detailpenjualan (PenjualanID, ProdukID, JumlahProduk, Subtotal) VALUES (?, ?, ?, ?)");
            $stmt2->bind_param("iiid", $penjualanID, $produkID, $jumlah, $subtotal);
            $stmt2->execute();

            // Kurangi stok produk
            $db->query("UPDATE produk SET Stok = Stok - $jumlah WHERE ProdukID=$produkID");
        }
    }

    // Update total harga di tabel penjualan
    $db->query("UPDATE penjualan SET TotalHarga=$totalHarga WHERE PenjualanID=$penjualanID");

    echo "<script>alert('Transaksi berhasil disimpan!'); window.location.href='penjualan.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="../assets/logo.png">

    <meta charset="UTF-8">
    <title>Input Penjualan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        .form-box { margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
        button { padding: 8px 12px; margin-top: 10px; background: #27ae60; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #1e8449; }
    </style>
</head>
<body>
    <h1>Transaksi Penjualan</h1>

    <form method="POST">
        <div class="form-box">
            <label>Pilih Pelanggan:</label>
            <select name="pelanggan" required>
                <?php while($row = $pelanggan->fetch_assoc()): ?>
                    <option value="<?= $row['PelangganID'] ?>"><?= $row['NamaPelanggan'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <h3>Pilih Produk</h3>
        <table>
            <tr>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Jumlah Beli</th>
            </tr>
            <?php while($row = $produk->fetch_assoc()): ?>
            <tr>
                <td>
                    <?= $row['NamaProduk'] ?>
                    <input type="hidden" name="produk[]" value="<?= $row['ProdukID'] ?>">
                </td>
                <td><?= number_format($row['Harga'],0,",",".") ?></td>
                <td><?= $row['Stok'] ?></td>
                <td><input type="number" name="jumlah[]" min="0" max="<?= $row['Stok'] ?>" value="0"></td>
            </tr>
            <?php endwhile; ?>
        </table>

        <button type="submit" name="simpan">Simpan Transaksi</button>
    </form>
</body>
</html>
