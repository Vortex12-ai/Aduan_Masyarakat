<?php
session_start();
include 'koneksi.php';

// === SECURITY CHECK UNTUK USER (FIXED) ===

// 1. Cek apakah sudah login DAN punya role
if (!isset($_SESSION['id_pengguna']) || !isset($_SESSION['role'])) {
    // Jika salah satu session (ID atau Role) tidak ada, tendang ke login
    header("Location: index.php"); 
    exit;
}

// 2. Cek apakah rolenya BUKAN user
if ($_SESSION['role'] != 'user') {
    // Jika rolenya 'admin', tendang ke panel admin
    header("Location: admin.php"); 
    exit;
}

// Lolos. Ini adalah User. Halaman akan di-load.
// === BATAS SECURITY CHECK ===

$id_pengguna = $_SESSION['id_pengguna'];
$result_pengguna = $koneksi->query("SELECT nama FROM pengguna WHERE id = $id_pengguna");
$data_pengguna = $result_pengguna->fetch_assoc();
$nama_pengguna = $data_pengguna['nama'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Lapor Desa</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body> 

    <div class="main-container" style="opacity: 1;"> <header class="dashboard-header">
            <div class="logo-container">
                <h3>Halo, <?php echo htmlspecialchars($nama_pengguna); ?>!</h3>
                <p>Selamat datang di Panel Aduan Anda</p>
            </div>
            
            <div class="settings-menu">
                <button id="settingsBtn" class="settings-btn">
                    <i class="fas fa-cog"></i>
                </button>
                <div id="settingsDropdown" class="settings-dropdown">
                    <a href="ganti_password.php">Ganti Password</a>
                    <a href="logout.php">Log Out</a>
                </div>
            </div>
        </header>

        <nav class="dashboard-nav">
            <button class="tab-link active" onclick="openTab(event, 'BuatLaporan')">Buat Laporan Baru</button>
            <button class="tab-link" onclick="openTab(event, 'CekLaporan')">Cek Laporan Saya</button>
            <button class="tab-link" onclick="openTab(event, 'Game')">Minigame</button>
        </nav>

        <div id="BuatLaporan" class="tab-content active">
            <main class="form-card">
                <h2>Formulir Aduan Masyarakat</h2>
                <form id="formAduan" action="lapor.php" method="POST">
                     <div class="form-group floating-label">
                        <textarea id="alamat" name="alamat" rows="3" required placeholder=" "></textarea>
                        <label for="alamat">Alamat Rumah Anda:</label>
                    </div>
                    
                    <div class="form-group floating-label">
                        <textarea id="isi_laporan" name="isi_laporan" rows="6" required placeholder=" "></textarea>
                        <label for="isi_laporan">Isi Aduan Anda:</label>
                    </div>

                    <button type="submit" class="btn btn-submit">
                        Kirim Laporan
                        <span class="icon-panah">→</span>
                    </button>
                </form>
            </main>
        </div>

        <div id="CekLaporan" class="tab-content">
            <div class="table-wrapper">
                <table class="table-laporan">
                    <thead>
                        <tr>
                            <th>ID Laporan</th>
                            <th>Isi Laporan</th>
                            <th>Tanggal Lapor</th>
                            <th>Status</th>
                            <th>Dilihat Admin</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql_laporan_saya = "SELECT id, isi_laporan, tanggal_lapor, status, dibaca FROM laporan WHERE id_pengguna = $id_pengguna ORDER BY id DESC";
                        $result_laporan_saya = $koneksi->query($sql_laporan_saya);
                        
                        if ($result_laporan_saya->num_rows > 0) {
                            while($row = $result_laporan_saya->fetch_assoc()) {
                                $status_class = strtolower($row["status"]);
                                $status_dibaca = ($row['dibaca'] == 1) 
                                    ? "<span class='status-dibaca'>Sudah Dilihat</span>" 
                                    : "<span class='status-belum-dibaca'>Belum Dilihat</span>";
                                
                                echo "<tr>";
                                echo "<td data-label='ID'>#" . $row["id"] . "</td>";
                                echo "<td data-label='Laporan' class='kolom-laporan'>" . htmlspecialchars($row["isi_laporan"]) . "</td>"; 
                                
                                echo "<td data-label='Tanggal' class='kolom-tanggal'>" . date('d M Y, H:i', strtotime($row["tanggal_lapor"])) . "</td>";
                                
                                echo "<td data-label='Status'><span class='status-badge status-" . $status_class . "'>" . $row["status"] . "</span></td>";
                                echo "<td data-label='Dilihat'>" . $status_dibaca . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='5'>Anda belum membuat laporan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div id="Game" class="tab-content">
             <div id="miniGame" class="game-container">
                <h4>Mini Game: Tebak Angka!</h4>
                <p>Saya memikirkan angka antara 1-100. Coba tebak!</p>
                <input type="number" id="tebakanGame" placeholder="Masukkan tebakan...">
                <button id="tombolTebak" class="btn-game-tebak">Tebak</button>
                <p id="hasilGame"></p>
            </div>
        </div>
        
    </div>
    
    <script src="script.js"></script>
</body>
</html>