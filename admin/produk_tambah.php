<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/Database.php';
$db = Database::getInstance()->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = $db->real_escape_string($_POST['nama']);
    $harga = (float)$_POST['harga'];
    $stok  = (int)$_POST['stok'];

    // insert produk baru
    $db->query("INSERT INTO produk (NamaProduk, Harga, Stok) VALUES ('$nama', $harga, $stok)");

    // ambil ProdukID terakhir yang baru ditambahkan
    $produkID = $db->insert_id;

    // log tambah produk (sekarang ada ProdukID)
    $db->query("INSERT INTO log_produk (ProdukID, NamaProduk, Aksi, User) 
                VALUES ($produkID, '$nama', 'Tambah', '{$_SESSION['user']['username']}')");

    header("Location: produk.php");
    exit;
}


$dashboard = ($_SESSION['user']['role'] === 'admin') ? 'dashboard.php' : '../petugas/dashboard.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="../assets/logo.png">

    <meta charset="UTF-8">
    <title>Tambah Produk</title>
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
            font-size: 20px;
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
            max-width: 500px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 {
            margin-bottom: 20px;
            color: #3DC2EC;
            text-align: center;
        }
        .form-group {
            position: relative;
            margin-bottom: 25px;
        }
        .form-group input {
            max-width: 475px;
            width: 100%;
            padding: 12px;
            border: 2px solid #ccc;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
            font-size: 14px;
        }
        .form-group input:focus {
            border-color: #3DC2EC;
        }
        .form-group label {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #888;
            pointer-events: none;
            transition: 0.3s;
        }
        .form-group input:focus + label,
        .form-group input:not(:placeholder-shown) + label {
            top: -8px;
            left: 10px;
            font-size: 12px;
            background: white;
            padding: 0 4px;
            color: #3DC2EC;
        }
        button {
            width: 100%;
            padding: 12px;
            border: 2px solid #3DC2EC;
            background: #3DC2EC;
            color: white;
            font-size: 15px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            transition: color 0.3s ease;
        }
        button::before {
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
        button:hover::before {
            left: 0;
        }
        button span {
            position: relative;
            z-index: 1;
            transition: color 0.3s ease;
        }
        button:hover span {
            color: #3DC2EC;
        }
    </style>
</head>
<body>
    <header>
        <h1>Tambah Produk</h1>
        <a href="<?= $dashboard ?>">Dashboard</a>
    </header>

    <div class="container">
        <h2>Form Tambah Produk</h2>
        <form method="post">
            <div class="form-group">
                <input type="text" name="nama" id="nama" required placeholder=" " />
                <label for="nama">Nama Produk</label>
            </div>
            <div class="form-group">
                <input type="number" name="harga" id="harga" required placeholder=" " />
                <label for="harga">Harga</label>
            </div>
            <div class="form-group">
                <input type="number" name="stok" id="stok" required placeholder=" " />
                <label for="stok">Stok</label>
            </div>
            <button type="submit"><span>Simpan Produk</span></button>
        </form>
    </div>
</body>
</html>
