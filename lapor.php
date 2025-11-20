<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_pengguna'])) {
    die("Anda harus login untuk membuat laporan.");
}

$id_pengguna = $_SESSION['id_pengguna'];

$stmt_user = $koneksi->prepare("SELECT nama, email, telepon FROM pengguna WHERE id = ?");
$stmt_user->bind_param("i", $id_pengguna);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
$user_data = $result_user->fetch_assoc();

$alamat = $_POST['alamat'];
$isi  = $_POST['isi_laporan'];
$nama = $user_data['nama'];
$email = $user_data['email'];
$telepon = $user_data['telepon'];

if (empty($alamat) || empty($isi)) {
    echo "Alamat dan Isi Laporan tidak boleh kosong.";
    exit;
}

$stmt = $koneksi->prepare("INSERT INTO laporan (id_pengguna, nama_pelapor, email, telepon, alamat, isi_laporan, status) VALUES (?, ?, ?, ?, ?, ?, 'Baru')");
$stmt->bind_param("isssss", $id_pengguna, $nama, $email, $telepon, $alamat, $isi);

if ($stmt->execute()) {
    header("Location: dashboard.php?tab=CekLaporan");
    exit;
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$koneksi->close();
?>