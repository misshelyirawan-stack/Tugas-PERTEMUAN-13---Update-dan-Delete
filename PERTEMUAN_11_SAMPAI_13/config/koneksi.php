<?php
    $server = "localhost";
    $user = "root";
    $pass = "";
    $database = "database_baru";
    $conn = mysqli_connect ($server, $user, $pass, $database);
if (!$conn) {
    die ("<script> alert('Gagal koneksi')
            </script>");} 
?>
<?php
// config/koneksi.php (tambahkan di bagian bawah)
/**
* Fungsi untuk mewajibkan user sudah login.
* Panggil di bagian atas setiap halaman yang perlu dilindungi.
*/
function requireLogin() {
if (session_status() === PHP_SESSION_NONE) {
session_start();
}
if (!isset($_SESSION['user_id'])) {
header('Location: ../auth/login.php');
exit;
}
}
// Penggunaan di halaman edit.php dan hapus.php:
// require_once '../config/koneksi.php';
// requireLogin(); // cukup satu baris!
?>