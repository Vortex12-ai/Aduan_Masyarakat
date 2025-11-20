<?php
session_start();
include 'koneksi.php';

// SECURITY CHECK: Hanya admin yang bisa menjalankan ini
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Akses dilarang. Anda bukan admin.");
}

// Ambil ID admin yang mau dihapus dari URL
$id_to_delete = $_GET['id'];
$current_admin_id = $_SESSION['id_pengguna'];

// Keamanan: Admin tidak bisa menghapus dirinya sendiri
if ($id_to_delete == $current_admin_id) {
    $_SESSION['admin_message'] = "Anda tidak bisa menghapus akun Anda sendiri!";
    $_SESSION['admin_message_type'] = 'error';
    header("Location: admin.php?tab=Pengaturan");
    exit;
}

// Siapkan query
$stmt = $koneksi->prepare("DELETE FROM pengguna WHERE id = ? AND role = 'admin'");
$stmt->bind_param("i", $id_to_delete);

if ($stmt->execute()) {
    // Sukses
    $_SESSION['admin_message'] = "Akun admin berhasil dihapus.";
    $_SESSION['admin_message_type'] = 'success';
} else {
    // Gagal
    $_SESSION['admin_message'] = "Gagal menghapus admin: " . $koneksi->error;
    $_SESSION['admin_message_type'] = 'error';
}

$stmt->close();
$koneksi->close();

// Redirect kembali ke halaman admin, langsung ke tab Pengaturan
header("Location: admin.php?tab=Pengaturan");
exit;
?>