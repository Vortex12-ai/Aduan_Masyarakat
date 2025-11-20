<?php
include 'koneksi.php';
$id = $_GET['id'];

// Tandai sebagai "dibaca" saat admin membukanya
$koneksi->query("UPDATE laporan SET dibaca = 1 WHERE id = $id");

$stmt = $koneksi->prepare("SELECT * FROM laporan WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Aduan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="main-container" style="opacity: 1; margin-top: 5vh;">
        <main class="auth-card" style="opacity: 1; animation: none;">
            <header>
                <h2>Edit Status Aduan</h2>
                <p>Ubah status laporan di bawah ini.</p>
            </header>
            
            <form action="update.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                
                <div class="form-group floating-label">
                    <input type="text" id="nama_pelapor" value="<?php echo htmlspecialchars($data['nama_pelapor']); ?>" readonly placeholder=" ">
                    <label for="nama_pelapor">Nama Pelapor:</label>
                </div>

                <div class="form-group floating-label">
                    <input type="text" id="email" value="<?php echo htmlspecialchars($data['email']); ?>" readonly placeholder=" ">
                    <label for="email">Email:</label>
                </div>

                <div class="form-group floating-label">
                    <input type="text" id="telepon" value="<?php echo htmlspecialchars($data['telepon']); ?>" readonly placeholder=" ">
                    <label for="telepon">Telepon:</label>
                </div>
                
                <div class="form-group floating-label">
                    <textarea id="alamat" rows="3" readonly placeholder=" "><?php echo htmlspecialchars($data['alamat']); ?></textarea>
                    <label for="alamat">Alamat:</label>
                </div>
                
                <div class="form-group floating-label">
                    <textarea id="isi_laporan" rows="6" readonly placeholder=" "><?php echo htmlspecialchars($data['isi_laporan']); ?></textarea>
                    <label for="isi_laporan">Isi Laporan:</label>
                </div>

                <div class="form-group floating-label" style="margin-top: 30px;">
                    <select id="status" name="status" class="form-group-select">
                        <option value="Baru" <?php if($data['status'] == 'Baru') echo 'selected'; ?>>Baru</option>
                        <option value="Diproses" <?php if($data['status'] == 'Diproses') echo 'selected'; ?>>Diproses</option>
                        <option value="Selesai" <?php if($data['status'] == 'Selesai') echo 'selected'; ?>>Selesai</option>
                    </select>
                    <label for="status">Ubah Status Aduan:</label>
                </div>
                
                <button type="submit" class="btn btn-submit">Update Status</button>
            </form>
        </main>
    </div>
    </body>
</html>