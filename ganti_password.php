<?php
session_start();
include 'koneksi.php';
if (!isset($_SESSION['id_pengguna'])) {
    header("Location: index.php");
    exit;
}
$id_pengguna = $_SESSION['id_pengguna'];
$pesan = "";
$is_success = false; // Untuk membedakan warna pesan

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pass_lama = $_POST['pass_lama'];
    $pass_baru = $_POST['pass_baru'];
    
    $stmt = $koneksi->prepare("SELECT password_hash FROM pengguna WHERE id = ?");
    $stmt->bind_param("i", $id_pengguna);
    $stmt->execute();
    $result = $stmt->get_result();
    $pengguna = $result->fetch_assoc();
    
    if (password_verify($pass_lama, $pengguna['password_hash'])) {
        $pass_baru_hash = password_hash($pass_baru, PASSWORD_DEFAULT);
        
        $stmt_update = $koneksi->prepare("UPDATE pengguna SET password_hash = ? WHERE id = ?");
        $stmt_update->bind_param("si", $pass_baru_hash, $id_pengguna);
        if ($stmt_update->execute()) {
            $pesan = "Password berhasil diperbarui!";
            $is_success = true;
        } else {
            $pesan = "Gagal memperbarui password.";
        }
    } else {
        $pesan = "Password lama Anda salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ganti Password</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* --- 1. Impor Font & Variabel Global (Root) --- */
        :root {
            --primary-color: #A78BFA;
            --primary-hover: #c4b5fd;
            --bg-color: #111827;
            --card-color: #1F2937;
            --border-color: #374151;
            --text-primary: #F9FAFB;
            --text-secondary: #9CA3AF;
            --red-color: #EF4444;
            --red-soft-bg: rgba(239, 68, 68, 0.1);
            --red-soft-border: rgba(239, 68, 68, 0.4);
            --green-soft-bg: rgba(16, 185, 129, 0.1);
            --green-soft-border: rgba(16, 185, 129, 0.4);
            --radius-main: 16px; 
            --transition-main: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        
        /* --- 3. Global Reset & Body Styling --- */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-primary);
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            width: 100%;
            padding: 20px;
            overflow-x: hidden;
        }

        /* --- 5. Konten Utama (Setelah Splash) --- */
        .auth-container {
            width: 100%;
            max-width: 450px;
            margin-top: 5vh;
        }
        
        /* --- 6. Desain "Simple & Elegant Pulse" (Login/Register) --- */
        .auth-card {
            position: relative;
            background: var(--card-color);
            border-radius: var(--radius-main);
            padding: 30px 40px;
            width: 100%;
            border: 1px solid var(--border-color);
            box-shadow: 0 0 15px rgba(167, 139, 250, 0.2);
            transition: var(--transition-main);
        }
        .auth-card:hover {
            box-shadow: 0 8px 40px rgba(167, 139, 250, 0.35);
            transform: translateY(-3px);
        }
        .auth-card header { 
            text-align: center; 
            margin-bottom: 20px;
        }
        
        /* === INI DIA CSS UNTUK LOGONYA === */
        .auth-logo {
            width: 70px;
            height: 70px;
            object-fit: contain;
            margin-bottom: 15px;
        }
        /* ================================ */
        
        .auth-card header h2 { font-weight: 700; color: var(--primary-color); margin-bottom: 5px; }
        .auth-card header p { font-size: 1rem; color: var(--text-secondary); }
        .auth-footer { text-align: center; margin-top: 25px; font-size: 0.9rem; color: var(--text-secondary); }
        .auth-footer a { color: var(--primary-color); font-weight: 600; text-decoration: none; transition: var(--transition-main); }
        .auth-footer a:hover { text-decoration: underline; color: var(--primary-hover); }

        /* --- 6C. Desain Halaman Error (BUAGUS +++) --- */
        .error-message {
            background-color: var(--red-soft-bg);
            border: 1px solid var(--red-soft-border);
            color: #F87171; /* red-400 */
            padding: 12px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 0.9rem;
            font-weight: 500;
            text-align: left;
        }
        /* Style untuk pesan SUKSES (BARU) */
        .success-message {
            background-color: var(--green-soft-bg);
            border: 1px solid var(--green-soft-border);
            color: #34D399; /* green-400 */
            padding: 12px;
            border-radius: 8px;
            margin-top: 20px;
            font-size: 0.9rem;
            font-weight: 500;
            text-align: left;
        }

        /* --- 7. Transisi Form "Floating Label" (Dark Mode) --- */
        .form-group { margin-bottom: 20px; }
        .form-group.floating-label { position: relative; margin-top: 25px; }
        .password-toggle-group { position: relative; }
        .toggle-password {
            position: absolute;
            top: 15px;
            right: 15px;
            color: var(--text-secondary);
            cursor: pointer;
            z-index: 2;
        }

        .floating-label label {
            position: absolute;
            top: 14px;
            left: 15px;
            font-size: 0.95rem;
            color: var(--text-secondary);
            transition: var(--transition-main);
            pointer-events: none;
            background: var(--card-color);
            padding: 0 5px;
        }
        .floating-label input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-size: 0.95rem;
            background: transparent;
            transition: var(--transition-main);
            color: var(--text-primary);
        }
        
        /* FIX: Teks nimpa ikon */
        .password-toggle-group .floating-label input {
            padding-right: 45px; 
        }
        
        .floating-label input:focus + label,
        .floating-label input:not(:placeholder-shown) + label {
            top: -10px;
            font-size: 0.8rem;
            color: var(--primary-color);
            font-weight: 500;
        }
        .form-group input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(167, 139, 250, 0.2);
        }

        /* FIX: Autofill Background Putih */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active  {
            -webkit-text-fill-color: var(--text-primary) !important;
            -webkit-box-shadow: 0 0 0 1000px var(--card-color) inset !important;
            transition: background-color 5000s ease-in-out 0s;
            caret-color: var(--text-primary);
        }
        
        /* --- 8. Tombol & Transisi (Elegan) --- */
        .btn-submit {
            width: 100%;
            padding: 14px;
            font-size: 1rem;
            font-weight: 600;
            color: var(--white);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
            background: linear-gradient(90deg, var(--primary-color), #8B5CF6, var(--primary-color));
            background-size: 200% 100%;
            transition: var(--transition-main);
        }
        .btn-submit:hover {
            background-position: 100% 0;
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(167, 139, 250, 0.3);
        }
    </style>
</head>
<body>
    <div class="auth-container" style="opacity: 1;"> <main class="auth-card" style="opacity: 1; animation: none;"> <header>
                <img src="Logo.png" alt="Lambang Garuda" class="auth-logo">

                <h2>Ganti Password</h2>
                
                <?php if (!empty($pesan)): ?>
                    <div class="error-message" style="<?php echo $is_success ? 'background-color:rgba(16, 185, 129, 0.1); border-color:rgba(16, 185, 129, 0.4); color:#34D399;' : ''; ?>">
                        <?php echo htmlspecialchars($pesan); ?>
                    </div>
                <?php endif; ?>
            </header>
            
            <form action="ganti_password.php" method="POST">
                <div class="form-group floating-label password-toggle-group">
                    <input type="password" id="pass_lama" name="pass_lama" required placeholder=" ">
                    <label>Password Lama:</label>
                    <i class="fas fa-eye toggle-password" data-target="pass_lama"></i>
                </div>
                <div class="form-group floating-label password-toggle-group">
                    <input type="password" id="pass_baru" name="pass_baru" required placeholder=" ">
                    <label>Password Baru:</label>
                    <i class="fas fa-eye toggle-password" data-target="pass_baru"></i>
                </div>
                <button type="submit" class="btn btn-submit">Update Password</button>
            </form>
            <footer class="auth-footer">
                <a href="dashboard.php">Kembali ke Dashboard</a>
            </footer>
        </main>
    </div>
    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // --- LOGIKA LIHAT PASSWORD (BARU) ---
            const toggles = document.querySelectorAll('.toggle-password');
            toggles.forEach(toggle => {
                toggle.addEventListener('click', function() {
                    const input = document.getElementById(this.dataset.target);
                    if (input.type === 'password') {
                        input.type = 'text';
                        this.classList.remove('fa-eye');
                        this.classList.add('fa-eye-slash');
                    } else {
                        input.type = 'password';
                        this.classList.remove('fa-eye-slash');
                        this.classList.add('fa-eye');
                    }
                });
            });
        });
    </script>
</body>
</html>