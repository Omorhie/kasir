<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/Database.php';
$db = Database::getInstance()->getConnection();

// Ambil data pelanggan (hanya yang aktif) & produk
$pelanggan = $db->query("SELECT * FROM pelanggan WHERE Status='Aktif'");
$produk    = $db->query("SELECT * FROM produk");


// Simpan transaksi
if (isset($_POST['simpan'])) {
    $pelangganID = $_POST['pelanggan'];
    $tanggal     = date("Y-m-d");
    $totalHarga  = 0;

    $stmt = $db->prepare("INSERT INTO penjualan (TanggalPenjualan, TotalHarga, PelangganID) VALUES (?, 0, ?)");
    $stmt->bind_param("si", $tanggal, $pelangganID);
    $stmt = $db->prepare("UPDATE pelanggan SET Status = 'Nonaktif' WHERE PelangganID = ?");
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

/* Animasi muncul */
@keyframes fadeInUp {
  0% {
    opacity: 0;
    transform: translateY(10px) scale(0.95);
  }
  100% {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

/* Elemen animasi umum */
.animate-field {
  opacity: 0;
  animation: fadeInUp 0.5s ease forwards;
}

/* Delay agar muncul bergantian */
.animate-delay-1 { animation-delay: 0.1s; }
.animate-delay-2 { animation-delay: 0.2s; }
.animate-delay-3 { animation-delay: 0.3s; }

/* Hover & fokus glow effect */
select:hover, 
input[type="number"]:hover, 
select:focus, 
input[type="number"]:focus {
  transform: scale(1.03);
  box-shadow: 0 0 8px rgba(0, 123, 255, 0.3);
  transition: 0.2s ease;
}

/* Tambahan efek smooth */
select, input[type="number"] {
  transition: all 0.3s ease;
  border-radius: 6px;
  padding: 6px 10px;
  border: 1px solid #ccc;
}


/* Efek bounce kecil */
@keyframes bounceSelect {
  0%   { transform: scale(1); }
  30%  { transform: scale(1.08); }
  50%  { transform: scale(0.95); }
  70%  { transform: scale(1.05); }
  100% { transform: scale(1); }
}

/* Class trigger animasi bounce */
.bounce {
  animation: bounceSelect 0.4s ease;
}


.btn:active {
  animation: bounceSelect 0.3s ease;
}


#tambahBtn{
    margin-top: -1px;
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
    <div style="display: flex; gap: 30px; align-items: flex-start; flex-wrap: wrap;">
        
        <!-- Kolom Kiri: Form Transaksi -->
        <div class="card" style="flex: 2 1 600px;">
            <h2>Form Transaksi</h2>
            <form method="POST" id="formTransaksi">
                <div>
                    <label>Pilih Pelanggan:</label>
<select name="pelanggan" required class="animate-field animate-delay-1">
    <option value="">-- Pilih Pelanggan --</option>
    <?php while($row = $pelanggan->fetch_assoc()): ?>
        <option value="<?= $row['PelangganID'] ?>"><?= $row['NamaPelanggan'] ?></option>
    <?php endwhile; ?>
</select>

                </div>

<h3>Pilih Produk</h3>

<div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
    <select id="produkSelect" class="animate-field animate-delay-1">
        <option value="">-- Pilih Produk --</option>
        <?php 
        $produk->data_seek(0);
        while($row = $produk->fetch_assoc()): 
        ?>
            <option 
                value="<?= $row['ProdukID'] ?>" 
                data-harga="<?= $row['Harga'] ?>" 
                data-stok="<?= $row['Stok'] ?>">
                <?= $row['NamaProduk'] ?> (Stok: <?= $row['Stok'] ?>)
            </option>
        <?php endwhile; ?>
    </select>

    <input type="number" id="jumlahInput" min="1" placeholder="Jumlah" class="animate-field animate-delay-2" style="width: 100px;">

    <button type="button" id="tambahBtn" class="btn animate-field animate-delay-3">
        <span>Tambah</span>
    </button>
</div>


<input type="hidden" name="produk[]" value="">
<input type="hidden" name="jumlah[]" value="">



                <div class="total-box">
                    Total Harga: Rp <span id="total">0</span>
                </div>

                <button type="submit" name="simpan" class="btn"><span>Simpan Transaksi</span></button>
            </form>
        </div>

        <!-- Kolom Kanan: Ringkasan Produk Dipilih -->
        <div class="card" style="flex: 1 1 300px;">
            <h2>Produk Dipilih</h2>
            <table id="tabelRingkasan">
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Jumlah</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr><td colspan="3">Belum ada produk dipilih</td></tr>
                </tbody>
            </table>
        </div>

    </div>
</div>


<script>
const produkSelect = document.getElementById("produkSelect");
const jumlahInput = document.getElementById("jumlahInput");
const tambahBtn = document.getElementById("tambahBtn");
const ringkasanBody = document.querySelector("#tabelRingkasan tbody");
const totalBox = document.getElementById("total");

let daftarProduk = []; // untuk menyimpan produk yang dipilih

function formatRupiah(angka) {
    return new Intl.NumberFormat("id-ID").format(angka);
}

function renderTabelRingkasan() {
    ringkasanBody.innerHTML = "";
    let total = 0;

    if (daftarProduk.length === 0) {
        ringkasanBody.innerHTML = `<tr><td colspan="4">Belum ada produk dipilih</td></tr>`;
    } else {
        daftarProduk.forEach((item, index) => {
            total += item.subtotal;
            const tr = document.createElement("tr");
            tr.innerHTML = `
                <td>${item.nama}</td>
                <td>${item.jumlah}</td>
                <td>Rp ${formatRupiah(item.subtotal)}</td>
                <td><button type="button" onclick="hapusProduk(${index})" style="background:red;color:white;border:none;padding:4px 8px;border-radius:6px;cursor:pointer;">X</button></td>
            `;
            ringkasanBody.appendChild(tr);
        });
    }

    // Update total
    totalBox.textContent = formatRupiah(total);

    // Update input tersembunyi agar bisa dikirim ke PHP
    document.querySelectorAll("input[name='produk[]']").forEach(el => el.remove());
    document.querySelectorAll("input[name='jumlah[]']").forEach(el => el.remove());

    const form = document.getElementById("formTransaksi");
    daftarProduk.forEach(item => {
        const pInput = document.createElement("input");
        pInput.type = "hidden";
        pInput.name = "produk[]";
        pInput.value = item.id;
        form.appendChild(pInput);

        const jInput = document.createElement("input");
        jInput.type = "hidden";
        jInput.name = "jumlah[]";
        jInput.value = item.jumlah;
        form.appendChild(jInput);
    });
}

function hapusProduk(index) {
    daftarProduk.splice(index, 1);
    renderTabelRingkasan();
}

tambahBtn.addEventListener("click", () => {
    const selectedOption = produkSelect.selectedOptions[0];
    const produkID = selectedOption.value;
    const nama = selectedOption.textContent.split("(")[0].trim();
    const harga = parseInt(selectedOption.dataset.harga);
    const stok = parseInt(selectedOption.dataset.stok);
    const jumlah = parseInt(jumlahInput.value);

    if (!produkID) {
        alert("Pilih produk terlebih dahulu!");
        return;
    }
    if (!jumlah || jumlah < 1) {
        alert("Masukkan jumlah pembelian!");
        return;
    }
    if (jumlah > stok) {
        alert("Jumlah melebihi stok!");
        return;
    }

    // Cek apakah produk sudah ditambahkan
    const existing = daftarProduk.find(p => p.id === produkID);
    if (existing) {
        existing.jumlah += jumlah;
        existing.subtotal = existing.jumlah * harga;
    } else {
        daftarProduk.push({
            id: produkID,
            nama,
            harga,
            jumlah,
            subtotal: harga * jumlah
        });
    }

    jumlahInput.value = "";
    produkSelect.value = "";
    renderTabelRingkasan();
});


</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const produkSelect = document.getElementById('produkSelect');
    const jumlahInput = document.getElementById('jumlahInput');

    produkSelect.addEventListener('change', function() {
        // Tambahkan class bounce
        jumlahInput.classList.add('bounce');

        // Hapus class setelah animasi selesai (supaya bisa diulang)
        jumlahInput.addEventListener('animationend', function handler() {
            jumlahInput.classList.remove('bounce');
            jumlahInput.removeEventListener('animationend', handler);
        });
    });
});
</script>


</body>
</html>
