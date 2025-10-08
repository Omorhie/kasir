<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/Database.php';
$db = Database::getInstance()->getConnection();

// Ambil semua produk
$produk = $db->query("SELECT * FROM produk ORDER BY ProdukID ASC");

// Hapus produk + log aktivitas
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $produkData = $db->query("SELECT NamaProduk FROM produk WHERE ProdukID=$id")->fetch_assoc();
    $nama = $produkData['NamaProduk'];

    $db->query("DELETE FROM produk WHERE ProdukID=$id");

    $db->query("INSERT INTO log_produk (ProdukID, NamaProduk, Aksi, User) 
                VALUES ($id, '$nama', 'Hapus', '{$_SESSION['user']['username']}')");

    header("Location: produk.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="../assets/logo.png">

    <meta charset="UTF-8">
    <title>Kelola Produk</title>
</head>

<style>
    /* =======================
   Global Style
======================= */
body {
    margin: 0;
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f4f9fb;
    color: #333;
}

/* =======================
   Header
======================= */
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

/* =======================
   Container & Card
======================= */
.container {
    padding: 30px 40px;
}

.card {
    background: white;
    border-radius: 14px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    padding: 25px 20px;
    margin-bottom: 20px;
    transition: transform 0.3s, box-shadow 0.3s;
}
.card:hover {
    transform: translateY(-4px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}
.card h2 {
    margin: 0 0 15px;
    color: #3DC2EC;
}

/* =======================
   Buttons & Links
======================= */
.btn {
    display: inline-block;
    padding: 10px 18px;
    border-radius: 8px;
    background: #3DC2EC;
    border: 2px solid #3DC2EC;
    color: white;
    font-weight: bold;
    font-size: 14px;
    text-decoration: none;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    transition: color 0.3s ease;
}
.btn::before {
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
.btn:hover::before {
    left: 0;
}
.btn span {
    position: relative;
    z-index: 1;
    transition: color 0.3s ease;
}
.btn:hover span {
    color: #3DC2EC;
}

/* =======================
   Forms
======================= */
form {
    margin: 0;
}
input, select, textarea {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin-bottom: 15px;
    font-size: 14px;
    outline: none;
    transition: border-color 0.3s, box-shadow 0.3s;
}
input:focus, select:focus, textarea:focus {
    border-color: #3DC2EC;
    box-shadow: 0 0 6px rgba(61, 194, 236, 0.5);
}

/* =======================
   Tables
======================= */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
table th, table td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
    text-align: left;
    font-size: 14px;
}
table th {
    background: #3DC2EC;
    color: white;
}
table tr:hover {
    background: #f1fbff;
}

/* =======================
   Alerts
======================= */
.alert {
    padding: 12px;
    border-radius: 6px;
    margin-bottom: 15px;
    font-size: 14px;
}
.alert-success {
    background: #d1f7e0;
    color: #0f5132;
    border: 1px solid #badbcc;
}
.alert-error {
    background: #f8d7da;
    color: #842029;
    border: 1px solid #f5c2c7;
}

/* Tambahkan setelah aturan .btn */
.btn-danger {
    border-color: #e74c3c;
    background: #e74c3c;
}
.btn-danger:hover::before {
    background: white;
}
.btn-danger:hover span {
    color: #e74c3c !important;
}


</style>
<body>
    <header>
        <h1>Kelola Produk</h1>
        <?php
        $dashboard = ($_SESSION['user']['role'] === 'admin') ? 'dashboard.php' : '../petugas/dashboard.php';
        ?>
        <a href="<?= $dashboard ?>">Dashboard</a>
    </header>

    <div class="container">
        <div class="card">
            <h2>Tambah Produk</h2>
            <a href="produk_tambah.php" class="btn"><span>+ Tambah Produk</span></a>
        </div>

        <div class="card">
            <h2>Daftar Produk</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
                <?php while($row = $produk->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['ProdukID'] ?></td>
                    <td><?= $row['NamaProduk'] ?></td>
                    <td>Rp <?= number_format($row['Harga'],0,",",".") ?></td>
                    <td><?= $row['Stok'] ?></td>
                    <td>
                        <a class="btn" href="produk_edit.php?id=<?= $row['ProdukID'] ?>"><span>Edit</span></a>
                        <a class="btn btn-danger" 
                        href="produk.php?hapus=<?= $row['ProdukID'] ?>" 
                        onclick="return confirm('Yakin hapus produk ini?')">
                        <span>Hapus</span>
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>
