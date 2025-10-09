<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/Database.php';
$db = Database::getInstance()->getConnection();

// Hapus pelanggan (soft delete)
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];

    // Pastikan kolom Status ada dan nilai 'Nonaktif'/'Aktif' konsisten di DB
    $stmt = $db->prepare("UPDATE pelanggan SET Status = 'Nonaktif' WHERE PelangganID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    // Redirect dengan flag success supaya toast muncul
    header("Location: pelanggan.php?success=1");
    exit;
}

// Ambil semua pelanggan yang masih aktif (perhatikan case 'Aktif')
$pelanggan = $db->query("SELECT * FROM pelanggan WHERE Status='Aktif' ORDER BY PelangganID ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="../assets/logo.png">
    <meta charset="UTF-8">
    <title>Kelola Pelanggan</title>
    <style>
        body { margin:0; font-family:"Segoe UI", Arial, sans-serif; background:#f4f9fb; color:#333; }
        header { background:#3DC2EC; color:white; padding:18px 30px; display:flex; justify-content:space-between; align-items:center; box-shadow:0 3px 8px rgba(0,0,0,0.1); }
        header h1 { margin:0; font-size:22px; }
        header a { text-decoration:none; color:white; background:rgba(255,255,255,0.2); padding:8px 14px; border-radius:6px; transition:0.3s; }
        header a:hover { background:white; color:#3DC2EC; }

        .container { padding:30px 40px; }
        .card { background:white; border-radius:14px; box-shadow:0 4px 15px rgba(0,0,0,0.1); padding:25px 20px; margin-bottom:20px; }
        .card h2 { margin:0 0 15px; color:#3DC2EC; }

        .btn { display:inline-block; padding:10px 18px; border-radius:8px; background:#3DC2EC; border:2px solid #3DC2EC; color:white; font-weight:bold; font-size:14px; text-decoration:none; cursor:pointer; position:relative; overflow:hidden; }
        .btn::before { content:""; position:absolute; top:0; left:-100%; width:100%; height:100%; background:white; transition:left .35s; z-index:0; }
        .btn:hover::before { left:0; }
        .btn span { position:relative; z-index:1; transition:color .3s; }
        .btn:hover span { color:#3DC2EC; }

        .btn-danger { border-color:#e74c3c; background:#e74c3c; }
        .btn-danger:hover span { color:#e74c3c; }

        table { width:100%; border-collapse:collapse; margin-top:15px; }
        table th, table td { padding:12px; border-bottom:1px solid #ddd; text-align:left; font-size:14px; }
        table th { background:#3DC2EC; color:white; }
        table tr:hover { background:#f1fbff; }

        /* popup */
        .popup-overlay { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); backdrop-filter: blur(3px); justify-content:center; align-items:center; z-index:1000; }
        .popup-overlay.active { display:flex; }
        .popup-card { background:#fff; border-radius:12px; padding:20px 24px; width:360px; box-shadow:0 8px 24px rgba(0,0,0,0.2); text-align:center; }
        .popup-card h3 { margin-top:0; color:#e74c3c; }
        .popup-buttons { margin-top:18px; display:flex; gap:12px; justify-content:center; }

        /* toast */
        .success-toast { position:fixed; bottom:24px; right:24px; background:#4caf50; color:#fff; padding:12px 16px; border-radius:8px; box-shadow:0 6px 18px rgba(0,0,0,0.15); font-weight:600; z-index:2000; animation: toastIn .35s; }
        @keyframes toastIn { from { transform:translateY(12px); opacity:0 } to { transform:translateY(0); opacity:1 } }

    </style>
</head>
<body>
    <header>
        <h1>Kelola Pelanggan</h1>
        <?php $dashboard = ($_SESSION['user']['role'] === 'admin') ? 'dashboard.php' : '../petugas/dashboard.php'; ?>
        <a href="<?= $dashboard ?>">Dashboard</a>
    </header>

    <div class="container">
        <div class="card">
            <h2>Tambah Pelanggan</h2>
            <a href="pelanggan_tambah.php" class="btn"><span>+ Tambah Pelanggan</span></a>
        </div>

        <div class="card">
            <h2>Daftar Pelanggan Aktif</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>No. Telepon</th>
                    <th>Aksi</th>
                </tr>
                <?php while($row = $pelanggan->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['PelangganID'] ?></td>
                    <td><?= htmlspecialchars($row['NamaPelanggan']) ?></td>
                    <td><?= htmlspecialchars($row['Alamat']) ?></td>
                    <td><?= htmlspecialchars($row['NomorTelepon']) ?></td>
                    <td>
                        <a class="btn" href="pelanggan_edit.php?id=<?= $row['PelangganID'] ?>"><span>Edit</span></a>
                        <a class="btn btn-danger" href="#" onclick="openPopup(<?= $row['PelangganID'] ?>, '<?= addslashes($row['NamaPelanggan']) ?>')"><span>Hapus</span></a>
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

  // **PERBAIKAN**: redirect ke pelanggan.php (bukan produk.php)
  document.getElementById("btnHapus").addEventListener("click", function() {
      if (hapusId) {
          // langsung navigasi ke handler PHP di halaman ini
          window.location.href = "pelanggan.php?hapus=" + hapusId;
      }
  });
</script>

<!-- Toast sukses -->
<?php if (isset($_GET['success'])): ?>
<div class="success-toast" id="successToast">
    Pelanggan berhasil dinonaktifkan.
</div>
<script>
  // hilangkan toast otomatis setelah 2.5s
  setTimeout(()=> {
    const t = document.getElementById('successToast');
    if (t) t.style.display = 'none';
  }, 2500);
</script>
<?php endif; ?>

</body>
</html>
