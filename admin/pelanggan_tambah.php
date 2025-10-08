<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/Database.php';
$db = Database::getInstance()->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telp   = $_POST['telp'];

    $stmt = $db->prepare("INSERT INTO pelanggan (NamaPelanggan, Alamat, NomorTelepon) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $alamat, $telp);
    $stmt->execute();

    header("Location: pelanggan.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="../assets/logo.png">


    <meta charset="UTF-8">
    <title>Tambah Pelanggan</title>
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
    background: rgba(255, 255, 255, 0.2);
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
    display: flex;
    justify-content: center;
}

.card {
    background: white;
    border-radius: 14px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    padding: 25px 20px;
    width: 100%;
    max-width: 500px;
}

.card h2 {
    margin: 0 0 20px;
    color: #3DC2EC;
    text-align: center;
}

/* Floating form group */
.form-group {
    position: relative;
    margin-bottom: 20px;
}

.form-group input {
    max-width: 475px;
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
    outline: none;
    background: transparent;
}

.form-group label {
    position: absolute;
    left: 12px;
    top: 12px;
    color: #888;
    font-size: 14px;
    pointer-events: none;
    transition: 0.2s ease all;
    background: white;
    padding: 0 4px;
}

.form-group input:focus,
.form-group input:not(:placeholder-shown) {
    border-color: #3DC2EC;
    box-shadow: 0 0 6px rgba(61, 194, 236, 0.3);
}

.form-group input:focus + label,
.form-group input:not(:placeholder-shown) + label {
    top: -8px;
    left: 8px;
    font-size: 12px;
    color: #3DC2EC;
}

/* Button */
.btn {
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
    text-align: center;
    width: 100%;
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
    </style>
</head>
<body>
    <header>
        <h1>Tambah Pelanggan</h1>
        <a href="pelanggan.php">Kembali</a>
    </header>

    <div class="container">
        <div class="card">
            <h2>Form Tambah Pelanggan</h2>
            <form method="POST">
                <div class="form-group">
                    <input type="text" name="nama" id="nama" placeholder=" " required>
                    <label for="nama">Nama Pelanggan</label>
                </div>
                <div class="form-group">
                    <input type="text" name="alamat" id="alamat" placeholder=" ">
                    <label for="alamat">Alamat</label>
                </div>
                <div class="form-group">
                    <input type="text" name="telp" id="telp" placeholder=" ">
                    <label for="telp">Nomor Telepon</label>
                </div>
                <button type="submit" class="btn"><span>Simpan</span></button>
            </form>
        </div>
    </div>
</body>
</html>
