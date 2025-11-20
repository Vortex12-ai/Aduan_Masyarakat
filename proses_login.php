<?php
session_start(); // Wajib ada
include 'koneksi.php';

$login_id = $_POST['login_id'];
$password = $_POST['password'];

if (empty($login_id) || empty($password)) {
    $_SESSION['error_message'] = "Email/Telepon dan Password tidak boleh kosong.";
    header("Location: index.php");
    exit;
}

// AMBIL ROLE DARI DATABASE
$stmt = $koneksi->prepare("SELECT id, nama, password_hash, role FROM pengguna WHERE email = ? OR telepon = ?");
$stmt->bind_param("ss", $login_id, $login_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 1) {
    $pengguna = $result->fetch_assoc();
    
    // Verifikasi password
    if (password_verify($password, $pengguna['password_hash'])) {
        
        // Simpan semua data penting ke session
        $_SESSION['id_pengguna'] = $pengguna['id'];
        $_SESSION['nama_pengguna'] = $pengguna['nama'];
        $_SESSION['role'] = $pengguna['role']; // SIMPAN ROLE
        
        // === INI DIA LOGIKA BARUNYA ===
        // Cek rolenya
        if ($pengguna['role'] == 'admin') {
            // Jika admin, lempar ke panel admin
            header("Location: admin.php");
            exit;
        } else {
            // Jika user biasa, lempar ke dashboard
            header("Location: dashboard.php");
            exit;
        }
        
    } else {
        // Password salah
        $_SESSION['error_message'] = "Password yang Anda masukkan salah.";
        header("Location: index.php");
        exit;
    }
} else {
    // Akun tidak ditemukan
    $_SESSION['error_message'] = "Akun tidak ditemukan. Silakan periksa kembali email/telepon Anda.";
    header("Location: index.php");
    exit;
}

$stmt->close();
$koneksi->close();
?>