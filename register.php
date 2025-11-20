<?php
session_start(); // Wajib ada untuk halaman error
$error_msg = '';
if (isset($_SESSION['error_message'])) {
    $error_msg = $_SESSION['error_message'];
    unset($_SESSION['error_message']); // Hapus error setelah ditampilkan
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Aduan Masyarakat (FIXED)</title>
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
            --radius-main: 16px; 
            --transition-main: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        /* --- 2. Animasi Keyframes --- */
        @keyframes fadeInMoveUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInSlideLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        /* Animasi BARU: Menghilangkan Splash Screen */
        @keyframes fadeOutSplash {
            from { 
                opacity: 1; 
                z-index: 999; 
            }
            99.9% {
                opacity: 0; 
                z-index: 999;
                transform: translateY(0); /* Tahan di tempat */
            }
            100% { 
                opacity: 0; 
                z-index: -1; /* Pindah ke belakang */
                transform: translateY(-100%); /* Sembunyikan total */
                pointer-events: none; 
            }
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

        /* --- 4. Splash Screen (FIXED: CSS Murni) --- */
        #splash-screen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            background: var(--bg-color);
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            opacity: 1;
            z-index: 999;
            /* INI FIX-NYA: Animasi fade-out otomatis */
            animation: fadeOutSplash 0.5s ease-out forwards;
            animation-delay: 2.8s; /* Total animasi teks + 0.7s tunggu */
        }
        .splash-text {
            font-size: 3rem;
            font-weight: 700;
            opacity: 0;
            animation: fadeInMoveUp 0.8s ease-out forwards;
        }
        .splash-text-1 { animation-delay: 0.5s; }
        .splash-text-2 { animation-delay: 0.8s; }
        .splash-text-3 { color: var(--primary-color); animation-delay: 1.1s; }

        /* --- 5. Konten Utama (Setelah Splash) --- */
        .auth-container {
            width: 100%;
            max-width: 450px;
            margin-top: 5vh;
            /* HAPUS 'opacity: 0' */
        }
        
        /* --- 6. Desain "Simple & Elegant Pulse" (Login/Register) --- */
        .auth-card {
            position: relative;
            background: var(--card-color);
            border-radius: var(--radius-main);
            padding: 30px 40px;
            width: 100%;
            border: 1px solid var(--border-color);
            
            /* INI FIX-NYA: Animasi masuk otomatis */
            opacity: 0; /* Mulai dari transparan */
            animation: fadeInSlideLeft 1s ease-out forwards;
            animation-delay: 3.0s; /* Mulai SETELAH splash screen hilang */
            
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

    <div id="splash-screen">
        <h1 class="splash-text splash-text-1">Layanan</h1>
        <h1 class="splash-text splash-text-2">Aduan</h1>
        <h1 class="splash-text splash-text-3">Masyarakat</h1>
    </div>

    <div class="auth-container">
        <main class="auth-card">
            <header>
                <img src="Logo.png" alt="Lambang Garuda" class="auth-logo">

                <h2>Buat Akun Baru</h2>
                <p>Isi data Anda untuk mendaftar</p>
                
                <?php if (!empty($error_msg)): ?>
                    <div class="error-message">
                        <?php echo htmlspecialchars($error_msg); ?>
                    </div>
                <?php endif; ?>
                
            </header>
            
            <form id="formRegister" action="proses_register.php" method="POST">
                
                <div class="form-group floating-label">
                    <input type="text" id="nama" name="nama" required placeholder=" ">
                    <label for="nama">Nama Lengkap:</label>
                </div>
                
                <div class="form-group floating-label">
                    <input type="email" id="email" name="email" required placeholder=" ">
                    <label for="email">Email:</label>
                </div>
                
                <div class="form-group floating-label">
                    <input type="tel" id="telepon" name="telepon" required placeholder=" " 
                           pattern="[0-9]*" inputmode="numeric" 
                           title="Hanya masukkan angka (0-9)">
                    <label for="telepon">Nomor Telepon:</label>
                </div>

                <div class="form-group floating-label password-toggle-group">
                    <input type="password" id="password" name="password" required placeholder=" ">
                    <label for="password">Buat Kata Sandi:</label>
                    <i class="fas fa-eye toggle-password" data-target="password"></i>
                </div>

                <button type="submit" class="btn btn-submit">
                    Daftar Akun
                    <span class="icon-panah">→</span>
                </button>
            </form>
            
            <footer class="auth-footer">
                Sudah punya akun? <a href="index.php">Login di sini</a>
            </footer>
        </main>
    </div>
    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
    
            // --- LOGIKA 1: SPLASH SCREEN (DIHAPUS DARI JS) ---
            // Animasi splash screen sekarang 100% di CSS.
            // Tidak perlu JS, jadi tidak mungkin gagal.

            // --- LOGIKA 2: LIHAT PASSWORD (BARU) ---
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