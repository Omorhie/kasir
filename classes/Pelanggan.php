<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/Database.php';

$db = Database::getInstance()->getConnection();

// ==================
// Tambah pelanggan
// ==================
if (isset($_POST['tambah'])) {
    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telp   = $_POST['telp'];

    $stmt = $db->prepare("INSERT INTO pelanggan (NamaPelanggan, Alamat, NomorTelepon) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $alamat, $telp);
    $stmt->execute();
    header("Location: pelanggan.php");
    exit;
}

// ==================
// Hapus pelanggan
// ==================
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $db->query("DELETE FROM pelanggan WHERE PelangganID=$id");
    header("Location: pelanggan.php");
    exit;
}

// ==================
// Edit pelanggan
// ==================
if (isset($_POST['update'])) {
    $id     = $_POST['id'];
    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telp   = $_POST['telp'];

    $stmt = $db->prepare("UPDATE pelanggan SET NamaPelanggan=?, Alamat=?, NomorTelepon=? WHERE PelangganID=?");
    $stmt->bind_param("sssi", $nama, $alamat, $telp, $id);
    $stmt->execute();
    header("Location: pelanggan.php");
    exit;
}

// Ambil data pelanggan
$data = $db->query("SELECT * FROM pelanggan ORDER BY PelangganID DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="../assets/logo.png">

    <meta charset="UTF-8">
    <title>Manajemen Pelanggan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table, th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        form { margin-top: 10px; }
        input, textarea { padding: 6px; margin: 4px 0; width: 100%; }
        button { padding: 6px 12px; margin-top: 6px; background: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #2980b9; }
        .btn-danger { background: #e74c3c; }
        .btn-danger:hover { background: #c0392b; }
    </style>
</head>
<body>
    <h1>Manajemen Pelanggan</h1>

    <!-- Form Tambah -->
    <h3>Tambah Pelanggan Baru</h3>
    <form method="POST">
        <input type="text" name="nama" placeholder="Nama Pelanggan" required>
        <textarea name="alamat" placeholder="Alamat"></textarea>
        <input type="text" name="telp" placeholder="Nomor Telepon">
        <button type="submit" name="tambah">Tambah</button>
    </form>

    <!-- Tabel Data -->
    <h3>Daftar Pelanggan</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = $data->fetch_assoc()): ?>
        <tr>
            <td><?= $row['PelangganID'] ?></td>
            <td><?= $row['NamaPelanggan'] ?></td>
            <td><?= $row['Alamat'] ?></td>
            <td><?= $row['NomorTelepon'] ?></td>
            <td>
                <!-- Tombol Edit -->
                <form method="POST" style="display:inline-block;">
                    <input type="hidden" name="id" value="<?= $row['PelangganID'] ?>">
                    <input type="text" name="nama" value="<?= $row['NamaPelanggan'] ?>" required>
                    <input type="text" name="alamat" value="<?= $row['Alamat'] ?>">
                    <input type="text" name="telp" value="<?= $row['NomorTelepon'] ?>">
                    <button type="submit" name="update">Update</button>
                </form>
                <!-- Tombol Hapus -->
                <a class="btn-danger" href="?hapus=<?= $row['PelangganID'] ?>" onclick="return confirm('Yakin hapus pelanggan ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
