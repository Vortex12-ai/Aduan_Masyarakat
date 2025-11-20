<?php
include 'koneksi.php';

$id = $_GET['id'];

$stmt = $koneksi->prepare("DELETE FROM laporan WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: admin.php");
    exit;
} else {
    echo "Error deleting record: " . $koneksi->error;
}

$stmt->close();
$koneksi->close();
?>