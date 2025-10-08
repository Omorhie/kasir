<?php
session_start();
require_once '../config/Database.php';
$db = Database::getInstance()->getConnection();

$error = '';
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $db->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if ($result && md5($password) === $result['password']) {
        $_SESSION['user'] = $result;
        if ($result['role'] === 'admin') {
            header("Location: ../admin/dashboard.php");
        } else {
            header("Location: ../petugas/dashboard.php");
        }
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="../assets/logo.png">

    <meta charset="UTF-8">
    <title>Login Kasir</title>
    <style>
        body {
            font-family: "Segoe UI", Arial, sans-serif;
            background: linear-gradient(135deg, #3DC2EC, #0096C7);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }
        .login-box {
            background: #fff;
            padding: 40px 30px;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.25);
            width: 360px;
            animation: fadeIn 0.6s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        h2 {
            margin: 0 0 30px;
            text-align: center;
            color: #2c3e50;
        }
        .input-group {
            position: relative;
            margin-bottom: 25px;
        }
        .input-group input {
            max-width: 335px;
            width: 100%;
            padding: 14px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
            background: none;
            outline: none;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .input-group input:focus {
            border-color: #3DC2EC;
            box-shadow: 0 0 6px rgba(61, 194, 236, 0.6);
        }
        .input-group label {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #888;
            font-size: 15px;
            pointer-events: none;
            transition: 0.3s ease all;
            background: #fff;
            padding: 0 5px;
        }
        .input-group input:focus + label,
        .input-group input:not(:placeholder-shown) + label {
            top: -8px;
            font-size: 13px;
            color: #3DC2EC;
        }
        button {
            width: 100%;
            padding: 13px;
            border: 2px solid #3DC2EC;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            background: #3DC2EC;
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
            transition: all 0.4s ease;
            z-index: 0;
        }
        button:hover::before {
            left: 0;
        }
        button span {
            position: relative;
            z-index: 1;
        }
        button:hover span {
            color: #3DC2EC;
        }
        .error {
            background: #f8d7da;
            color: #842029;
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 6px;
            font-size: 14px;
            border: 1px solid #f5c2c7;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Login Kasir</h2>
        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="input-group">
                <input type="text" name="username" required placeholder=" ">
                <label>Username</label>
            </div>
            <div class="input-group">
                <input type="password" name="password" required placeholder=" ">
                <label>Password</label>
            </div>
            <button type="submit" name="login"><span>Login</span></button>
        </form>
    </div>
</body>
</html>
