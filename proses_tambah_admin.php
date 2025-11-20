<?php
session_start();
include 'koneksi.php';

// SECURITY CHECK: Hanya admin yang bisa menjalankan ini
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    die("Akses dilarang. Anda bukan admin.");
}

// Ambil data dari form
$nama = $_POST['nama'];
$email = $_POST['email'];
$telepon = $_POST['telepon'];
$password = $_POST['password'];

// Set role-nya langsung jadi 'admin'
$role = 'admin';

if (empty($nama) || empty($email) || empty($telepon) || empty($password)) {
    $_SESSION['admin_message'] = "Harap isi semua bidang untuk admin baru.";
    $_SESSION['admin_message_type'] = 'error'; // Tipe pesan (untuk styling)
    header("Location: admin.php?tab=Pengaturan"); // Kembali ke tab Pengaturan
    exit;
}

// --- INI DIA FIX-NYA (Validasi Angka di sisi Server) ---
// ctype_digit() adalah fungsi PHP untuk cek apakah SEMUA karakter adalah angka
if (!ctype_digit($telepon)) {
    $_SESSION['admin_message'] = "Nomor Telepon hanya boleh berisi angka (0-9).";
    $_SESSION['admin_message_type'] = 'error';
    header("Location: admin.php?tab=Pengaturan");
    exit;
}
// --- BATAS FIX ---

// Hash password
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// Siapkan query
$stmt = $koneksi->prepare("INSERT INTO pengguna (nama, email, telepon, password_hash, role) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $nama, $email, $telepon, $password_hash, $role);

if ($stmt->execute()) {
    // Sukses
    $_SESSION['admin_message'] = "Admin baru ($nama) berhasil ditambahkan!";
    $_SESSION['admin_message_type'] = 'success'; // Tipe pesan
} else {
    // Gagal
    if ($koneksi->errno == 1062) {
        $_SESSION['admin_message'] = "Email atau Nomor Telepon ($email / $telepon) sudah terdaftar.";
    } else {
        $_SESSION['admin_message'] = "Registrasi admin gagal: " . $koneksi->error;
    }
    $_SESSION['admin_message_type'] = 'error';
}

$stmt->close();
$koneksi->close();

// Redirect kembali ke halaman admin, langsung ke tab Pengaturan
header("Location: admin.php?tab=Pengaturan");
exit;
?>