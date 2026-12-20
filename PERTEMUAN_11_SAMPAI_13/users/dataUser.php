<?php
// users/dataUser.php
session_start();
require_once '../config/koneksi.php';

// Proteksi halaman: harus login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}
$currentId = (int)$_SESSION['user_id'];

// Tangkap pesan notifikasi dari redirect (?msg=...)
$msg       = $_GET['msg'] ?? '';
$notif     = '';
$notifType = '';

switch ($msg) {
    case 'deleted':     $notif = 'Data berhasil dihapus.';     
                        $notifType='success'; break;
    case 'updated':     $notif = 'Data berhasil diperbarui.'; 
                        $notifType='success'; break;
    case 'not_found':   $notif = 'Data tidak ditemukan.';      
                        $notifType='error'; break;
    case 'denied':      $notif = 'Akses ditolak! Anda hanya boleh mengedit atau menghapus data milik Anda sendiri.';
                        $notifType = 'error'; break;
    case 'error':       $notif = 'Terjadi kesalahan sistem.';    
                        $notifType='error'; break;
}
// ★ Variabel $keyword harus dibuat DI SINI
$keyword = trim($_GET['keyword'] ?? '');
$users   = [];

if ($keyword !== '') {
    // Ada kata kunci -> cari berdasarkan nama atau email
    $param = "%" . $keyword . "%";
    $stmt  = mysqli_prepare($conn,
        "SELECT * FROM users WHERE name LIKE ? OR email LIKE ? ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, "ss", $param, $param);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
    mysqli_stmt_close($stmt);
} else {
    // Tidak ada kata kunci -> tampilkan semua
    $result = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
    if (!$result) {
        die('Query gagal: ' . mysqli_error($conn));
    }
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Users - PWeb Akademik</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="brand">PWeb Akademik</a>
        <div>
            <a href="../auth/register.php">+ Tambah User</a>
            <a href="../auth/logout.php">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="table-wrapper">
            <h2 style="margin-bottom:20px; color:#1F4E79">
                Daftar Pengguna Terdaftar
            </h2>

            <?php if ($notif): ?>
                <div class="alert alert-<?= $notifType ?>"><?= htmlspecialchars($notif) ?></div>
            <?php endif; ?>

            <!-- Form Pencarian (Latihan 2) -->
            <form method="GET" action="" style="display:flex; gap:10px; margin-bottom:20px;">
                <input type="text" name="keyword" placeholder="Cari nama atau email..."
                       value="<?= htmlspecialchars($keyword) ?>"
                       style="flex:1; padding:10px; border:1px solid #ddd; border-radius:6px;">
                <button type="submit" class="btn btn-primary" style="width:auto;">Cari</button>
                <?php if ($keyword !== ''): ?>
                    <a href="dataUser.php" class="btn btn-danger" style="padding:10px 16px;">Reset</a>
                <?php endif; ?>
            </form>

            <?php if (empty($users)): ?>
                <p style="text-align:center; color:#888">
                    Data pengguna tidak ditemukan.
                </p>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($users as $user): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($user['name']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td><?= htmlspecialchars($user['address']) ?></td>
                                <td>
                                    <a href="detail.php?id=<?= $user['id'] ?>"
                                       class="btn btn-primary"
                                       style="font-size:12px; padding: 5px 10px">
                                        Detail
                                    </a>
                                    <!-- Tombol Edit -->
                                    <a href="edit.php?id=<?= $user['id'] ?>"
                                       class="btn"
                                       style="font-size:12px;padding:5px 10px;
                                       background:#28a745;color:white;margin-left:5px">
                                        Edit<!-- ★ TAMBAHKAN TOMBOL HAPUS INI ★ -->
                                    <a href="javascript:void(0)"
                                       onclick="konfirmasiHapus(<?= $user['id'] ?>)"
                                       class="btn btn-danger"
                                       style="margin-left:5px">
                                        Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <script src="../assets/js/script.js"></script>
</body>
</html>