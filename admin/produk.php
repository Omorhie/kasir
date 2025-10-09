<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/Database.php';
$db = Database::getInstance()->getConnection();

// Ambil semua produk
$produk = $db->query("SELECT * FROM produk WHERE Status='aktif' ORDER BY ProdukID ASC");

// Hapus produk + log aktivitas
// Hapus produk + log aktivitas (dengan pengecekan transaksi)
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];

    // Cek apakah produk sedang digunakan di detailpenjualan
    $cek = $db->query("SELECT COUNT(*) AS total FROM detailpenjualan WHERE ProdukID = $id");
    $row = $cek->fetch_assoc();

    // Jika aman, ambil nama produk
    $produkData = $db->query("SELECT NamaProduk FROM produk WHERE ProdukID=$id")->fetch_assoc();
    $nama = $produkData['NamaProduk'];

    // Hapus dari tabel produk
    $db->query("UPDATE produk SET Status='nonaktif' WHERE ProdukID=$id");


    // Simpan log penghapusan
    $db->query("INSERT INTO log_produk (ProdukID, NamaProduk, Aksi, User) 
                VALUES ($id, '$nama', 'Hapus', '{$_SESSION['user']['username']}')");

header("Location: produk.php?success=1");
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
    color: #3DC2EC !important; 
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
    color: 
}
.btn-danger:hover::before {
    background: white;
}
.btn-danger:hover span {
    color: #e74c3c !important;
}


/* =========================
   Popup Konfirmasi
========================= */
.popup-overlay {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.4);
    backdrop-filter: blur(4px);
    justify-content: center;
    align-items: center;
    z-index: 1000;
    transition: opacity 0.3s ease;
}
.popup-overlay.active {
    display: flex;
    opacity: 1;
}
.popup-card {
    background: #fff;
    border-radius: 12px;
    padding: 25px 30px;
    width: 360px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.2);
    text-align: center;
    animation: popupFade 0.3s ease;
}
.popup-card h3 {
    margin-top: 0;
    color: #e74c3c;
}
.popup-buttons {
    margin-top: 20px;
    display: flex;
    justify-content: space-evenly;
}
@keyframes popupFade {
    from { transform: scale(0.9); opacity: 0; }
    to { transform: scale(1); opacity: 1; }
}

/* =========================
   Toast Notification
========================= */
.success-toast {
    position: fixed;
    bottom: 30px;
    right: 30px;
    background: #4caf50;
    color: white;
    padding: 14px 20px;
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    font-weight: bold;
    opacity: 0;
    transform: translateY(20px);
    animation: toastFade 0.5s forwards, toastHide 0.5s 2.5s forwards;
    z-index: 2000;
}

@keyframes toastFade {
  from { opacity: 0; transform: translateY(20px); }
  to { opacity: 1; transform: translateY(0); }
}

@keyframes toastHide {
  from { opacity: 1; transform: translateY(0); }
  to { opacity: 0; transform: translateY(20px); }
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
<a class="btn btn-danger" href="#" onclick="openPopup(<?= $row['ProdukID'] ?>, '<?= addslashes($row['NamaProduk']) ?>')">
    <span>Hapus</span>
</a>

                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>

    <!-- Popup Konfirmasi -->
<div id="popup" class="popup-overlay">
  <div class="popup-card">
    <h3>Konfirmasi Hapus</h3>
    <p>Apakah Anda yakin ingin menghapus <strong id="popup-nama"></strong>?</p>
    <div class="popup-buttons">
      <button class="btn btn-danger" id="btnHapus"><span>Ya, Hapus</span></button>
      <button class="btn" onclick="closePopup()"><span>Batal</span></button>
    </div>
  </div>
</div>

<script>
  let hapusId = null;

  function openPopup(id, nama) {
      hapusId = id;
      document.getElementById("popup-nama").textContent = nama;
      document.getElementById("popup").classList.add("active");
  }

  function closePopup() {
      document.getElementById("popup").classList.remove("active");
  }

  document.getElementById("btnHapus").addEventListener("click", function() {
      if (hapusId) {
          window.location.href = "produk.php?hapus=" + hapusId;
      }
  });

</script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const toast = document.getElementById("successToast");
    if (toast) {
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }
});
</script>


<!-- Notifikasi Sukses -->
<?php if (isset($_GET['success'])): ?>
<div class="success-toast" id="successToast">
    Produk berhasil dihapus!
</div>
<?php endif; ?>


</body>
</html>
