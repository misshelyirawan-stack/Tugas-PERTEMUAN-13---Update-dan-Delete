<?php
// users/hapus.php
session_start();
require_once '../config/koneksi.php';
// ── Proteksi halaman: hanya user yang login yang boleh akses ──
if (!isset($_SESSION['user_id'])) {
header('Location: ../auth/login.php');
exit;
}
// ── Ambil ID dari URL dan paksa ke integer ──
$id = (int)($_GET['id'] ?? 0);
// ── Validasi ID: harus lebih dari 0 ──
if ($id <= 0) {
header('Location: dataUser.php?msg=id_invalid');
exit;
}
// ── Cek apakah data dengan ID ini benar-benar ada ──
$cek = mysqli_prepare($conn, 'SELECT id FROM users WHERE id = ? LIMIT
1');
if (!$cek) {
die('Query gagal: ' . mysqli_error($conn));
}
mysqli_stmt_bind_param($cek, 'i', $id);
mysqli_stmt_execute($cek);
$cekResult = mysqli_stmt_get_result($cek);
mysqli_stmt_close($cek);
if (mysqli_num_rows($cekResult) === 0) {
// Data tidak ditemukan, redirect dengan pesan error
header('Location: dataUser.php?msg=not_found');
exit;
}
// ── Jalankan perintah DELETE ──
$stmt = mysqli_prepare($conn, 'DELETE FROM users WHERE id = ?');
if (!$stmt) {
die('Query gagal: ' . mysqli_error($conn));
}
mysqli_stmt_bind_param($stmt, 'i', $id);
if (mysqli_stmt_execute($stmt)) {
// Berhasil hapus → redirect dengan pesan sukses
mysqli_stmt_close($stmt);
header('Location: dataUser.php?msg=deleted');
exit;
} else {
// Gagal hapus → redirect dengan pesan error
mysqli_stmt_close($stmt);
header('Location: dataUser.php?msg=error');
exit;
}
?>