<?php
session_start(); 

// === SECURITY CHECK UNTUK ADMIN (FIXED) ===
if (!isset($_SESSION['id_pengguna']) || !isset($_SESSION['role'])) {
    header("Location: index.php");
    exit;
}
if ($_SESSION['role'] != 'admin') {
    header("Location: dashboard.php"); 
    exit;
}
// === BATAS SECURITY CHECK ===

// Ambil pesan error/sukses jika ada (untuk form tambah admin)
$admin_msg = '';
$admin_msg_type = 'error'; // default
if (isset($_SESSION['admin_message'])) {
    $admin_msg = $_SESSION['admin_message'];
    $admin_msg_type = $_SESSION['admin_message_type'];
    unset($_SESSION['admin_message']); // Hapus setelah ditampilkan
    unset($_SESSION['admin_message_type']);
}

// Sertakan koneksi (dibutuhkan oleh SEMUA tab)
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Daftar Aduan</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="main-container" style="opacity: 1;"> <header class="admin-header">
            <h2>Panel Admin Aduan</h2>
            <p>Daftar aduan yang telah masuk ke Bupati/Walikota.</p>
        </header>

        <?php        
        // --- PHP UNTUK INFO BOXES ---
        $result_total = $koneksi->query("SELECT COUNT(*) as total FROM laporan");
        $data_total = $result_total->fetch_assoc();
        $total_laporan = $data_total['total'];
        
        $result_baru = $koneksi->query("SELECT COUNT(*) as total_baru FROM laporan WHERE status='Baru'");
        $data_baru = $result_baru->fetch_assoc();
        $laporan_baru = $data_baru['total_baru'];
        
        $laporan_terakhir = "Belum ada";
        if ($total_laporan > 0) {
            $result_last = $koneksi->query("SELECT nama_pelapor, tanggal_lapor FROM laporan ORDER BY id DESC LIMIT 1");
            $data_last = $result_last->fetch_assoc();
            $laporan_terakhir = $data_last['nama_pelapor'] . " (pada " . date('d M Y H:i', strtotime($data_last['tanggal_lapor'])) . ")";
        }
        ?>

        <div class="info-boxes hidden-section">
            <div class="info-box">
                <h4>Total Laporan</h4>
                <p><?php echo $total_laporan; ?></p>
            </div>
            <div class="info-box">
                <h4>Laporan Baru</h4>
                <p><?php echo $laporan_baru; ?></p>
            </div>
            <div class="info-box">
                <h4>Laporan Terakhir</h4>
                <p><?php echo htmlspecialchars($laporan_terakhir); ?></p>
            </div>
        </div>
        
        <nav class="dashboard-nav">
            <button class="tab-link active" onclick="openTab(event, 'LaporanMasuk')">Laporan Masuk</button>
            <button class="tab-link" onclick="openTab(event, 'CetakLaporan')">Cetak Laporan</button>
            <button class="tab-link" onclick="openTab(event, 'PengaturanAdmin')">Pengaturan Admin</button>
        </nav>

        <div id="LaporanMasuk" class="tab-content active" style="display: block;">
            <div class="table-wrapper">
                <table class="table-laporan">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Alamat</th>
                            <th>Laporan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = "SELECT * FROM laporan ORDER BY CASE status WHEN 'Baru' THEN 1 WHEN 'Diproses' THEN 2 WHEN 'Selesai' THEN 3 END, id DESC";
                        $result = $koneksi->query($sql);
                        
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                $status_class = strtolower($row["status"]);
                                echo "<tr>";
                                echo "<td data-label='ID'>" . $row["id"] . "</td>";
                                echo "<td data-label='Nama'>" . htmlspecialchars($row["nama_pelapor"]) . "</td>";
                                echo "<td data-label='Email'>" . htmlspecialchars($row["email"]) . "</td>";
                                echo "<td data-label='Telepon'>" . htmlspecialchars($row["telepon"]) . "</td>";
                                echo "<td data-label='Alamat' class='kolom-laporan'>" . htmlspecialchars($row["alamat"]) . "</td>";
                                echo "<td data-label='Laporan' class='kolom-laporan'>" . htmlspecialchars($row["isi_laporan"]) . "</td>";
                                echo "<td data-label='Status'><span class='status-badge status-" . $status_class . "'>" . $row["status"] . "</span></td>";
                                echo "<td data-label='Aksi' class='aksi-buttons'>";
                                echo "<a href='edit.php?id=" . $row["id"] . "' class='btn-aksi btn-edit'>Edit</a>";
                                echo "<a href='hapus.php?id=" . $row["id"] . "' class='btn-aksi btn-hapus' onclick='return confirm(\"Yakin ingin menghapus?\");'>Hapus</a>";
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='8'>Tidak ada aduan</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="CetakLaporan" class="tab-content">
            <button onclick="window.print()" class="btn-submit" style="width: 250px; margin-bottom: 20px;">
                Cetak Semua Laporan
            </button>
            <div class="table-wrapper">
                <table class="table-laporan">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Alamat</th>
                            <th>Laporan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Kita query ulang (atau bisa pakai $result, tapi ini lebih aman)
                        $sql_cetak = "SELECT * FROM laporan ORDER BY id DESC";
                        $result_cetak = $koneksi->query($sql_cetak);
                        
                        if ($result_cetak->num_rows > 0) {
                            while($row_cetak = $result_cetak->fetch_assoc()) {
                                $status_class = strtolower($row_cetak["status"]);
                                echo "<tr>";
                                echo "<td data-label='ID'>" . $row_cetak["id"] . "</td>";
                                echo "<td data-label='Nama'>" . htmlspecialchars($row_cetak["nama_pelapor"]) . "</td>";
                                echo "<td data-label='Email'>" . htmlspecialchars($row_cetak["email"]) . "</td>";
                                echo "<td data-label='Telepon'>" . htmlspecialchars($row_cetak["telepon"]) . "</td>";
                                echo "<td data-label='Alamat' class='kolom-laporan'>" . htmlspecialchars($row_cetak["alamat"]) . "</td>";
                                echo "<td data-label='Laporan' class='kolom-laporan'>" . htmlspecialchars($row_cetak["isi_laporan"]) . "</td>";
                                echo "<td data-label='Status'><span class='status-badge status-" . $status_class . "'>" . $row_cetak["status"] . "</span></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='7'>Tidak ada aduan</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="PengaturanAdmin" class="tab-content">
            <div class="form-card">
                <header>
                    <h2>Tambah Admin Baru</h2>
                    <p>Buat akun baru dengan role 'admin'.</p>

                    <?php if (!empty($admin_msg)): ?>
                        <div class="<?php echo ($admin_msg_type == 'success') ? 'success-message' : 'error-message'; ?>">
                            <?php echo htmlspecialchars($admin_msg); ?>
                        </div>
                    <?php endif; ?>
                </header>
                
                <form action="proses_tambah_admin.php" method="POST">
                    <div class="form-group floating-label">
                        <input type="text" id="nama" name="nama" required placeholder=" ">
                        <label for="nama">Nama Lengkap Admin:</label>
                    </div>
                    <div class="form-group floating-label">
                        <input type="email" id="email" name="email" required placeholder=" ">
                        <label for="email">Email Admin:</label>
                    </div>
                    
                    <div class="form-group floating-label">
                        <input type="tel" id="telepon" name="telepon" required placeholder=" "
                               pattern="[0-9]*" inputmode="numeric" 
                               title="Hanya masukkan angka (0-9)">
                        <label for="telepon">Nomor Telepon:</label>
                    </div>
                    <div class="form-group floating-label password-toggle-group">
                        <input type="password" id="password" name="password" required placeholder=" ">
                        <label for="password">Password Admin:</label>
                        <i class="fas fa-eye toggle-password" data-target="password"></i>
                    </div>
                    <button type="submit" class="btn-submit">
                        Tambahkan Admin
                    </button>
                </form>
            </div>
            
            <div class="table-wrapper" style="margin-top: 30px;">
                <table class="table-laporan">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Admin</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql_admin = "SELECT id, nama, email, telepon FROM pengguna WHERE role = 'admin' ORDER BY id";
                        $result_admin = $koneksi->query($sql_admin);
                        
                        if ($result_admin->num_rows > 0) {
                            while($row_admin = $result_admin->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td data-label='ID'>" . $row_admin["id"] . "</td>";
                                echo "<td data-label='Nama'>" . htmlspecialchars($row_admin["nama"]) . "</td>";
                                echo "<td data-label='Email'>" . htmlspecialchars($row_admin["email"]) . "</td>";
                                echo "<td data-label='Telepon'>" . htmlspecialchars($row_admin["telepon"]) . "</td>";
                                echo "<td data-label='Aksi' class='aksi-buttons'>";
                                
                                // Keamanan: Jangan biarkan admin hapus diri sendiri
                                if ($row_admin['id'] == $_SESSION['id_pengguna']) {
                                    echo " (Anda)";
                                } else {
                                    echo "<a href='hapus_admin.php?id=" . $row_admin["id"] . "' class='btn-aksi btn-hapus' onclick='return confirm(\"Yakin ingin menghapus admin ini?\");'>Hapus</a>";
                                }
                                
                                echo "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5'>Hanya ada 1 admin (Anda)</td></tr>";
                        }
                        $koneksi->close();
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
    
    <script src="script.js"></script>
</body>
</html>