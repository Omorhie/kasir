<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/Database.php';
$db = Database::getInstance()->getConnection();

// Ambil semua pelanggan
$pelanggan = $db->query("SELECT * FROM pelanggan ORDER BY PelangganID ASC");

// Hapus pelanggan
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $db->query("DELETE FROM pelanggan WHERE PelangganID=$id");
    header("Location: pelanggan.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="../assets/logo.png">

    <meta charset="UTF-8">
    <title>Kelola Pelanggan</title>
    <style>
        body {
            margin: 0;
            font-family: "Segoe UI", Arial, sans-serif;
            background: #f4f9fb;
            color: #333;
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

        .btn-danger {
            border-color: #e74c3c !important;
            background: #e74c3c !important;
        }
        .btn-danger:hover span {
            color: #e74c3c !important;
        }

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
    </style>
</head>
<body>
    <header>
        <h1>Kelola Pelanggan</h1>
        <?php
        $dashboard = ($_SESSION['user']['role'] === 'admin') ? 'dashboard.php' : '../petugas/dashboard.php';
        ?>
        <a href="<?= $dashboard ?>">Dashboard</a>
    </header>

    <div class="container">
        <div class="card">
            <h2>Tambah Pelanggan</h2>
            <a href="pelanggan_tambah.php" class="btn"><span>+ Tambah Pelanggan</span></a>
        </div>

        <div class="card">
            <h2>Daftar Pelanggan</h2>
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
                        <a class="btn btn-danger" href="pelanggan.php?hapus=<?= $row['PelangganID'] ?>" onclick="return confirm('Yakin hapus pelanggan ini?')"><span>Hapus</span></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>
