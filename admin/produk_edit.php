<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/Database.php';
$db = Database::getInstance()->getConnection();

// Pastikan ada id
if (!isset($_GET['id'])) {
    header("Location: produk.php");
    exit;
}

$id = (int)$_GET['id'];
$produk = $db->query("SELECT * FROM produk WHERE ProdukID=$id")->fetch_assoc();

if (!$produk) {
    echo "Produk tidak ditemukan!";
    exit;
}

// Proses update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok  = $_POST['stok'];

    $stmt = $db->prepare("UPDATE produk SET NamaProduk=?, Harga=?, Stok=? WHERE ProdukID=?");
    $stmt->bind_param("sdii", $nama, $harga, $stok, $id);
    $stmt->execute();

    // Log edit
    $db->query("INSERT INTO log_produk (ProdukID, NamaProduk, Aksi, User) 
                VALUES ($id, '$nama', 'Edit', '{$_SESSION['user']['username']}')");

    header("Location: produk.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="../assets/logo.png">

    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <style>
        /* =======================
           Global
        ======================= */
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
            max-width: 450px;
            margin: auto;
        }
        .card h2 {
            margin-top: 0;
            margin-bottom: 20px;
            color: #3DC2EC;
            text-align: center;
        }

        /* =======================
           Floating Label Input
        ======================= */
        .form-group {
            position: relative;
            margin-bottom: 25px;
        }
        .form-group input {
            max-width: 425px;
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .form-group input:focus {
            border-color: #3DC2EC;
            box-shadow: 0 0 6px rgba(61,194,236,0.5);
        }
        .form-group label {
            position: absolute;
            top: 12px;
            left: 12px;
            color: #777;
            font-size: 14px;
            background: white;
            padding: 0 5px;
            transition: 0.3s;
            pointer-events: none;
        }
        .form-group input:focus + label,
        .form-group input:not(:placeholder-shown) + label {
            top: -8px;
            font-size: 12px;
            color: #3DC2EC;
        }

        /* =======================
           Button
        ======================= */
        .btn {
            display: inline-block;
            width: 100%;
            padding: 12px;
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

        .back-link {
            text-align: center;
            margin-top: 20px;
        }
        .back-link a {
            text-decoration: none;
            color: #3DC2EC;
            font-weight: bold;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header>
        <h1>Edit Produk</h1>
        <a href="produk.php">Kembali</a>
    </header>

    <div class="container">
        <div class="card">
            <h2>Form Edit Produk</h2>
            <form method="POST">
                <div class="form-group">
                    <input type="text" name="nama" value="<?= htmlspecialchars($produk['NamaProduk']) ?>" placeholder=" " required>
                    <label>Nama Produk</label>
                </div>
                <div class="form-group">
                    <input type="number" step="0.01" name="harga" value="<?= htmlspecialchars($produk['Harga']) ?>" placeholder=" " required>
                    <label>Harga</label>
                </div>
                <div class="form-group">
                    <input type="number" name="stok" value="<?= htmlspecialchars($produk['Stok']) ?>" placeholder=" " required>
                    <label>Stok</label>
                </div>
                <button type="submit" class="btn"><span>Simpan Perubahan</span></button>
            </form>
        </div>
    </div>
</body>
</html>
