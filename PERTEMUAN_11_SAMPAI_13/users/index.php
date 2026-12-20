<?php
// users/index.php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$user_name  = $_SESSION['user_name'] ?? 'Pengguna';
$user_email = $_SESSION['user_email'] ?? '-';
require_once '../config/koneksi.php';

// Hitung total user
$qTotal    = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$totalUser = mysqli_fetch_assoc($qTotal)['total'] ?? 0;

// Ambil 3 user terakhir yang mendaftar
$qTerbaru    = mysqli_query($conn, "SELECT name, email FROM users ORDER BY id DESC LIMIT 3");
$userTerbaru = [];
while ($row = mysqli_fetch_assoc($qTerbaru)) {
    $userTerbaru[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - PWeb Akademik</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="brand">PWeb Akademik</a>
        <div>
            <span style="color: #cce0f5; font-size:14px">
                Halo, <?= htmlspecialchars($user_name) ?>
            </span>
            <a href="dataUser.php">Data Users</a>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="table-wrapper">
            <h2 style="color:#1F4E79; margin-bottom:15px">
                Selamat Datang, <?= htmlspecialchars($user_name) ?>!
            </h2>
            <p>
            <div style="background:#f5f9ff; padding:15px; border-radius:8px; margin:20px 0; border-left:4px solid #2E75B6;">
                <p><strong>Total Pengguna Terdaftar:</strong> <?= $totalUser ?> akun</p>
            </div>

            <h3 style="color:#1F4E79; margin-bottom:10px;">3 Pengguna Terbaru</h3>
            <table style="margin-bottom:20px;">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($userTerbaru as $u): ?>
                        <tr>
                            <td><?= htmlspecialchars($u['name']) ?></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
                Anda telah berhasil login sebagai:
                <strong><?= htmlspecialchars($user_email) ?></strong>
            </p>
            <br>
            <a href="dataUser.php"
               class="btn btn-primary"
               style="display:inline-block; width:auto">
                Lihat Data Users
            </a>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>