<?php
session_start();
require_once '../classes/User.php';

$message = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = new User();
    if ($user->register($_POST['username'], $_POST['password'], $_POST['role'])) {
        $message = "✅ User berhasil dibuat!";
    } else {
        $message = "❌ Gagal membuat user.";
    }
}

$dashboard = (isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin') 
    ? '../admin/dashboard.php' 
    : '../petugas/dashboard.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="icon" type="image/png" href="../assets/logo.png">

    <meta charset="UTF-8">
    <title>Register User</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4faff;
        }

        /* Navbar */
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
            color: white;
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

        /* Container */
        .container {
            max-width: 400px;
            margin: 50px auto;
            background: #fff;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        /* Floating input */
        .form-group {
            position: relative;
            margin-bottom: 20px;
        }
        .form-group input {
            max-width: 380px;
            width: 100%;
            padding: 12px 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            background: transparent;
        }

            .form-group select {
            width: 100%;
            padding: 12px 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            background: transparent;
        }
        .form-group label {
            position: absolute;
            top: 12px;
            left: 12px;
            color: #999;
            font-size: 14px;
            transition: 0.3s ease all;
            pointer-events: none;
            background: white;
            padding: 0 5px;
        }
        .form-group input:focus + label,
        .form-group input:not(:placeholder-shown) + label,
        .form-group select:focus + label,
        .form-group select:valid + label {
            top: -8px;
            left: 8px;
            font-size: 12px;
            color: #3DC2EC;
        }

        /* Button */
        button {
            width: 100%;
            padding: 12px;
            background: #3DC2EC;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        button:hover {
            background: #2a9cc9;
            transform: scale(1.05);
            box-shadow: 0 3px 8px rgba(61,194,236,0.4);
        }

        /* Message */
        .message {
            text-align: center;
            margin-top: 10px;
            color: #333;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <header>
        <h1>Register User</h1>
        <a href="<?= $dashboard ?>">Dashboard</a>
    </header>

    <div class="container">
        <h1>Register User</h1>
        <form method="POST">
            <div class="form-group">
                <input type="text" name="username" id="username" required placeholder=" " />
                <label for="username">Username</label>
            </div>
            <div class="form-group">
                <input type="password" name="password" id="password" required placeholder=" " />
                <label for="password">Password</label>
            </div>
            <div class="form-group">
                <select name="role" id="role" required>
                    <option value="" disabled selected hidden></option>
                    <option value="petugas">Petugas</option>
                    <option value="admin">Admin</option>
                </select>
                <label for="role">Role</label>
            </div>
            <button type="submit">Register</button>
        </form>
        <?php if (!empty($message)): ?>
            <div class="message"><?= $message ?></div>
        <?php endif; ?>
    </div>
</body>
</html>
