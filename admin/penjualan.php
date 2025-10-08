<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/Database.php';
$db = Database::getInstance()->getConnection();

// Ambil data pelanggan & produk
$pelanggan = $db->query("SELECT * FROM pelanggan");
$produk    = $db->query("SELECT * FROM produk");

// Simpan transaksi
if (isset($_POST['simpan'])) {
    $pelangganID = $_POST['pelanggan'];
    $tanggal     = date("Y-m-d");
    $totalHarga  = 0;

    $stmt = $db->prepare("INSERT INTO penjualan (TanggalPenjualan, TotalHarga, PelangganID) VALUES (?, 0, ?)");
    $stmt->bind_param("si", $tanggal, $pelangganID);
    $stmt->execute();
    $penjualanID = $stmt->insert_id;

    foreach ($_POST['produk'] as $key => $produkID) {
        $jumlah = $_POST['jumlah'][$key];
        if ($jumlah > 0) {
            $qProduk = $db->query("SELECT * FROM produk WHERE ProdukID=$produkID")->fetch_assoc();
            $subtotal = $qProduk['Harga'] * $jumlah;
            $totalHarga += $subtotal;

            $stmt2 = $db->prepare("INSERT INTO detailpenjualan (PenjualanID, ProdukID, JumlahProduk, Subtotal) VALUES (?, ?, ?, ?)");
            $stmt2->bind_param("iiid", $penjualanID, $produkID, $jumlah, $subtotal);
            $stmt2->execute();

            $db->query("UPDATE produk SET Stok = Stok - $jumlah WHERE ProdukID=$produkID");
        }
    }

    $db->query("UPDATE penjualan SET TotalHarga=$totalHarga WHERE PenjualanID=$penjualanID");

    header("Location: struk.php?id=$penjualanID");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="../assets/logo.png">

    <meta charset="UTF-8">
    <title>Transaksi Penjualan</title>
    <style>
/* Global */
body {
    margin: 0;
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f4f9fb;
    color: #333;
}

/* Header / Navbar */
header {
    background: #3DC2EC;
    color: white;
    padding: 18px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
}

header h1 {
    margin: 0;
    font-size: 22px;
}

header a {
    text-decoration: none;
    color: white;
    background: rgba(255, 255, 255, 0.2);
    padding: 8px 14px;
    border-radius: 6px;
    transition: 0.3s;
}

header a:hover {
    background: white;
    color: #3DC2EC;
}

/* Container & Card */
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

/* Form Input */
label {
    font-weight: 600;
    margin-right: 10px;
}

select,
input[type="number"] {
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    margin: 5px 0 15px;
    font-size: 14px;
    outline: none;
    transition: border-color 0.3s, box-shadow 0.3s;
}

select:focus,
input[type="number"]:focus {
    border-color: #3DC2EC;
    box-shadow: 0 0 6px rgba(61, 194, 236, 0.5);
}

/* Table */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

th,
td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}

th {
    background: #3DC2EC;
    color: white;
}

tr:nth-child(even) {
    background: #f9f9f9;
}

tr:hover {
    background: #f1faff;
}

/* Button */
.btn {
    display: inline-block;
    padding: 10px 18px;
    margin-top: 15px;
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

/* Total Box */
.total-box {
    margin-top: 20px;
    font-size: 18px;
    font-weight: bold;
    color: #3DC2EC;
}

    </style>
</head>
<body>
    <header>
        <h1>Transaksi Penjualan</h1>
        <?php $dashboard = ($_SESSION['user']['role'] === 'admin') ? '../admin/dashboard.php' : '../petugas/dashboard.php'; ?>
        <a href="<?= $dashboard ?>">Kembali</a>
    </header>

    <div class="container">
        <div class="card">
            <h2>Form Transaksi</h2>
            <form method="POST">
                <div>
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
                        <th>Subtotal</th>
                    </tr>
                    <?php while($row = $produk->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?= $row['NamaProduk'] ?>
                            <input type="hidden" name="produk[]" value="<?= $row['ProdukID'] ?>">
                        </td>
                        <td class="harga" data-harga="<?= $row['Harga'] ?>"><?= number_format($row['Harga'],0,",",".") ?></td>
                        <td><?= $row['Stok'] ?></td>
                        <td><input type="number" name="jumlah[]" class="jumlah" min="0" max="<?= $row['Stok'] ?>" value="0"></td>
                        <td class="subtotal">0</td>
                    </tr>
                    <?php endwhile; ?>
                </table>

                <div class="total-box">
                    Total Harga: Rp <span id="total">0</span>
                </div>

                <button type="submit" name="simpan" class="btn"><span>Simpan Transaksi</span></button>
            </form>
        </div>
    </div>

    <script>
        const jumlahInputs = document.querySelectorAll(".jumlah");
        const totalBox = document.getElementById("total");

        function formatRupiah(angka) {
            return new Intl.NumberFormat("id-ID").format(angka);
        }

        function hitungTotal() {
            let total = 0;
            document.querySelectorAll("tr").forEach(tr => {
                const harga = tr.querySelector(".harga")?.dataset.harga;
                const jumlah = tr.querySelector(".jumlah")?.value;
                const subtotalCell = tr.querySelector(".subtotal");
                if (harga && jumlah !== null) {
                    let subtotal = parseInt(harga) * parseInt(jumlah || 0);
                    total += subtotal;
                    if (subtotalCell) subtotalCell.textContent = formatRupiah(subtotal);
                }
            });
            totalBox.textContent = formatRupiah(total);
        }

        jumlahInputs.forEach(input => {
            input.addEventListener("input", hitungTotal);
        });
    </script>
</body>
</html>
