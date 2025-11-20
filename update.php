<?php
include 'koneksi.php';

$id = $_POST['id'];
$status = $_POST['status'];

$stmt = $koneksi->prepare("UPDATE laporan SET status = ? WHERE id = ?");
$stmt->bind_param("si", $status, $id);

if ($stmt->execute()) {
    header("Location: admin.php");
    exit;
} else {
    echo "Error updating record: " . $koneksi->error;
}

$stmt->close();
$koneksi->close();
?>