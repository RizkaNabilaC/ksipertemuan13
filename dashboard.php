<?php
session_start();

// Cek apakah user sudah login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Pengguna</title>
    <style>
        /* === DASHBOARD TEMA HIJAU — DESAIN PANEL LEBAR === */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #d8f3dc, #b7e4c7);
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #2e7d32;
            color: white;
            padding: 20px 40px;
            text-align: center;
            font-size: 22px;
            letter-spacing: 1px;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.2);
        }

        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 40px auto;
            width: 80%;
            max-width: 800px;
            background: #ffffff;
            border-radius: 15px;
            padding: 30px 40px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h2 {
            color: #1b5e20;
            margin-bottom: 10px;
        }

        .info {
            background: #e8f5e9;
            border-left: 5px solid #43a047;
            padding: 15px 20px;
            border-radius: 8px;
            width: 100%;
            text-align: left;
            margin-bottom: 25px;
            box-sizing: border-box;
        }

        .info p {
            margin: 6px 0;
            color: #2e7d32;
        }

        .menu {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .menu a {
            text-decoration: none;
            background-color: #43a047;
            color: white;
            padding: 12px 25px;
            border-radius: 8px;
            font-size: 15px;
            transition: 0.3s;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .menu a:hover {
            background-color: #2e7d32;
            transform: translateY(-2px);
        }

        .admin-link {
            background-color: #66bb6a;
        }

        .admin-link:hover {
            background-color: #388e3c;
        }

        .logout {
            background-color: #9ccc65;
        }

        .logout:hover {
            background-color: #7cb342;
        }

        footer {
            text-align: center;
            color: #4e6e58;
            padding: 15px;
            margin-top: 30px;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <header>
         Dashboard Pengguna
    </header>

    <div class="container">
        <h2>Selamat Datang, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong>!</h2>

        <div class="info">
            <p><b>Email:</b> <?= htmlspecialchars($_SESSION['email']); ?></p>
            <p><b>Role:</b> <?= htmlspecialchars($_SESSION['role']); ?></p>
        </div>

        <div class="menu">
            <?php if ($_SESSION['role'] == 'admin'): ?>
                <a href="admin.php" class="admin-link">👑 Halaman Admin</a>
            <?php endif; ?>
            <a href="profile.php">👤 Profil Saya</a>
            <a href="logout.php" class="logout">🚪 Logout</a>
        </div>
    </div>

    <footer>
        © <?= date("Y") ?> Aplikasi User Management | Tema Hijau by Rizka 🌱
    </footer>

</body>
</html>
