<?php
session_start(); // Wajib ada
include 'koneksi.php';

$nama = $_POST['nama'];
$email = $_POST['email'];
$telepon = $_POST['telepon'];
$password = $_POST['password'];

if (empty($nama) || empty($email) || empty($telepon) || empty($password)) {
    $_SESSION['error_message'] = "Harap isi semua bidang.";
    header("Location: register.php");
    exit;
}

// --- INI DIA FIX-NYA (Validasi Angka di sisi Server) ---
// ctype_digit() adalah fungsi PHP untuk cek apakah SEMUA karakter adalah angka
if (!ctype_digit($telepon)) {
    $_SESSION['error_message'] = "Nomor Telepon hanya boleh berisi angka (0-9).";
    header("Location: register.php");
    exit;
}
// --- BATAS FIX ---

$password_hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $koneksi->prepare("INSERT INTO pengguna (nama, email, telepon, password_hash, role) VALUES (?, ?, ?, ?, 'user')"); // Role 'user'
$stmt->bind_param("ssss", $nama, $email, $telepon, $password_hash);

if ($stmt->execute()) {
    $_SESSION['error_message'] = "Registrasi berhasil! Silakan login."; 
    header("Location: index.php");
    exit;
} else {
    if ($koneksi->errno == 1062) {
        $_SESSION['error_message'] = "Email atau Nomor Telepon sudah terdaftar.";
    } else {
        $_SESSION['error_message'] = "Registrasi gagal: " . $koneksi->error;
    }
    header("Location: register.php");
    exit;
}
$stmt->close();
$koneksi->close();
?>