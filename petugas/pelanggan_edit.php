<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/Database.php';
$db = Database::getInstance()->getConnection();

if (!isset($_GET['id'])) {
    header("Location: pelanggan.php");
    exit;
}

$id = (int)$_GET['id'];

// Ambil data pelanggan berdasarkan ID
$stmt = $db->prepare("SELECT * FROM pelanggan WHERE PelangganID = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$pelanggan = $result->fetch_assoc();

if (!$pelanggan) {
    header("Location: pelanggan.php");
    exit;
}

// Update data pelanggan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $telp   = $_POST['telp'];

    $stmt = $db->prepare("UPDATE pelanggan SET NamaPelanggan=?, Alamat=?, NomorTelepon=? WHERE PelangganID=?");
    $stmt->bind_param("sssi", $nama, $alamat, $telp, $id);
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
    <title>Edit Pelanggan</title>
    <style>
body {
    margin: 0;
    font-family: "Segoe UI", Arial, sans-serif;
    background: #f4f9fb;
    color: #333;
}

header {
    background: #4B70F5;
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
    color: #4B70F5;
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
    color: #4B70F5;
    text-align: center;
}

form {
    display: flex;
    flex-direction: column; /* Input berjejer ke bawah */
    gap: 15px; /* Jarak antar input */
}

input,
textarea {
    max-width: 475px;
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    font-size: 14px;
    outline: none;
    transition: border-color 0.3s, box-shadow 0.3s;
    display: block;
}

input:focus,
textarea:focus {
    border-color: #4B70F5;
    box-shadow: 0 0 6px rgba(61, 194, 236, 0.5);
}

.btn {
    padding: 12px;
    border-radius: 8px;
    background: #4B70F5;
    border: 2px solid #4B70F5;
    color: white;
    font-weight: bold;
    font-size: 14px;
    text-decoration: none;
    cursor: pointer;
    position: relative;
    overflow: hidden;
    transition: color 0.3s ease;
    text-align: center;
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
    color: #4B70F5;
}
    </style>
</head>
<body>
    <header>
        <h1>Edit Pelanggan</h1>
        <a href="pelanggan.php">Kembali</a>
    </header>

    <div class="container">
        <div class="card">
            <h2>Form Edit Pelanggan</h2>
            <form method="POST">
                <input type="text" name="nama" placeholder="Nama Pelanggan" value="<?= htmlspecialchars($pelanggan['NamaPelanggan']) ?>" required>
                <input type="text" name="alamat" placeholder="Alamat" value="<?= htmlspecialchars($pelanggan['Alamat']) ?>">
                <input type="text" name="telp" placeholder="Nomor Telepon" value="<?= htmlspecialchars($pelanggan['NomorTelepon']) ?>">
                <button type="submit" class="btn"><span>Update</span></button>
            </form>
        </div>
    </div>
</body>
</html>
