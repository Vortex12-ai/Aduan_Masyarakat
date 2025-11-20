/* ===================================================================
   File JS Lengkap - v12 (FIX: Tab Redirect)
   =================================================================== */

document.addEventListener("DOMContentLoaded", function() {
    
    // --- LOGIKA 1: SPLASH SCREEN (DIHAPUS DARI JS) ---
    // Animasi murni di CSS, bebas bug.

    // --- LOGIKA 2: ANIMASI SAAT SCROLL ---
    // (Hanya berjalan di admin.php)
    const hiddenSections = document.querySelectorAll('.hidden-section');
    if (hiddenSections.length > 0) {
        const options = {
            root: null,
            threshold: 0.15,
            rootMargin: '0px'
        };
        const observer = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, options);
        hiddenSections.forEach(section => {
            observer.observe(section);
        });
    }

    // --- LOGIKA 3: NAVIGASI TAB (DASHBOARD & ADMIN) ---
    aturNavigasiTab();
    
    // --- LOGIKA 4: MENU PENGATURAN (DASHBOARD) ---
    aturMenuPengaturan();
    
    // --- LOGIKA 5: MINIGAME (DASHBOARD & ADMIN) ---
    aturGameDashboard();
    aturGameAdmin();
    
    // --- LOGIKA 6: LIHAT PASSWORD ---
    aturPasswordToggle();
});


// --- FUNGSI 3: NAVIGASI TAB (DASHBOARD & ADMIN) - (FIXED) ---
function aturNavigasiTab() {
    const urlParams = new URLSearchParams(window.location.search);
    const tab = urlParams.get('tab');
    
    let defaultTabId = null;

    // Cek halaman apa
    if (document.getElementById('LaporanMasuk')) { // Ini admin.php
        defaultTabId = 'LaporanMasuk';
        if (tab === 'Pengaturan') {
            const targetButton = document.querySelector("button[onclick*='PengaturanAdmin']");
            if (targetButton) targetButton.click();
            return; // Selesai
        }
    } else if (document.getElementById('BuatLaporan')) { // Ini dashboard.php
        defaultTabId = 'BuatLaporan';
        if (tab === 'CekLaporan') {
            const targetButton = document.querySelector("button[onclick*='CekLaporan']");
            if (targetButton) targetButton.click();
            return; // Selesai
        }
    }

    // Jika tidak ada parameter tab, tampilkan default
    if (defaultTabId && !tab) {
        const defaultTabElement = document.getElementById(defaultTabId);
        if (defaultTabElement) {
            defaultTabElement.style.display = "block";
            // Pastikan tombolnya juga aktif
            const defaultButton = document.querySelector(`.tab-link[onclick*='${defaultTabId}']`);
            if (defaultButton) {
                defaultButton.classList.add('active');
            }
        }
    }
}


// Fungsi ini dipanggil oleh tombol (inline HTML)
function openTab(evt, namaTab) {
    let tabContent = document.getElementsByClassName("tab-content");
    for (let i = 0; i < tabContent.length; i++) {
        tabContent[i].style.display = "none";
        tabContent[i].classList.remove("active");
    }
    let tabLinks = document.getElementsByClassName("tab-link");
    for (let i = 0; i < tabLinks.length; i++) {
        tabLinks[i].classList.remove("active");
    }
    const tabAktif = document.getElementById(namaTab);
    if(tabAktif) {
        tabAktif.style.display = "block";
        tabAktif.classList.add("active");
    }
    if(evt) evt.currentTarget.classList.add("active");
}

// --- FUNGSI 4: MENU PENGATURAN (DASHBOARD) ---
function aturMenuPengaturan() {
    const settingsBtn = document.getElementById("settingsBtn");
    const settingsDropdown = document.getElementById("settingsDropdown");
    if (settingsBtn) {
        settingsBtn.addEventListener("click", () => {
            settingsDropdown.classList.toggle("show");
        });
    }
    window.addEventListener("click", function(event) {
        if (settingsBtn && !settingsBtn.contains(event.target)) {
            if (settingsDropdown && settingsDropdown.classList.contains('show')) {
                settingsDropdown.classList.remove('show');
            }
        }
    });
}

// --- FUNGSI 5A: MINIGAME (DASHBOARD) ---
function aturGameDashboard() {
    const tombolTebak = document.getElementById("tombolTebak");
    const inputTebakan = document.getElementById("tebakanGame");
    const hasilGame = document.getElementById("hasilGame");

    if (tombolTebak) { // Cek jika elemennya ada
        let angkaRahasia, jumlahTebakan;
        function mulaiGame() {
            angkaRahasia = Math.floor(Math.random() * 100) + 1;
            jumlahTebakan = 0;
            hasilGame.textContent = "Silakan mulai menebak!";
            if(inputTebakan) inputTebakan.value = "";
        }
        mulaiGame(); 
        tombolTebak.addEventListener("click", () => {
            const tebakan = parseInt(inputTebakan.value);
            jumlahTebakan++;
            if (isNaN(tebakan) || tebakan < 1 || tebakan > 100) {
                hasilGame.textContent = "Masukkan angka antara 1 dan 100.";
            } else if (tebakan < angkaRahasia) {
                hasilGame.textContent = `Tebakan ke-${jumlahTebakan}: Terlalu rendah!`;
            } else if (tebakan > angkaRahasia) {
                hasilGame.textContent = `Tebakan ke-${jumlahTebakan}: Terlalu tinggi!`;
            } else {
                hasilGame.textContent = `🎉 Benar! Angkanya ${angkaRahasia}. (${jumlahTebakan} tebakan)`;
                setTimeout(mulaiGame, 3000);
            }
        });
    }
}

// --- FUNGSI 5B: MINIGAME (ADMIN) ---
function aturGameAdmin() {
    const tombolGame = document.getElementById("tombolGame");
    const miniGameDiv = document.getElementById("miniGameAdmin");
    const tombolTebak = document.getElementById("tombolTebakAdmin");
    const inputTebakan = document.getElementById("tebakanGameAdmin");
    const hasilGame = document.getElementById("hasilGameAdmin");

    if (tombolGame && miniGameDiv && tombolTebak && inputTebakan && hasilGame) {
        let angkaRahasia, jumlahTebakan;
        function mulaiGame() {
            angkaRahasia = Math.floor(Math.random() * 100) + 1;
            jumlahTebakan = 0;
            hasilGame.textContent = "Silakan mulai menebak!";
            inputTebakan.value = "";
        }

        tombolGame.addEventListener("click", () => {
            if(miniGameDiv.style.display === "none") {
                miniGameDiv.style.display = "block";
                mulaiGame();
            } else {
                miniGameDiv.style.display = "none";
            }
        });

        tombolTebak.addEventListener("click", () => {
            const tebakan = parseInt(inputTebakan.value);
            jumlahTebakan++;
            if (isNaN(tebakan) || tebakan < 1 || tebakan > 100) {
                hasilGame.textContent = "Masukkan angka antara 1 dan 100.";
            } else if (tebakan < angkaRahasia) {
                hasilGame.textContent = `Tebakan ke-${jumlahTebakan}: Terlalu rendah!`;
            } else if (tebakan > angkaRahasia) {
                hasilGame.textContent = `Tebakan ke-${jumlahTebakan}: Terlalu tinggi!`;
            } else {
                hasilGame.textContent = `🎉 Benar! Angkanya ${angkaRahasia}. (${jumlahTebakan} tebakan)`;
                setTimeout(mulaiGame, 3000);
            }
        });
    }
}

// --- FUNGSI 6: LIHAT PASSWORD ---
function aturPasswordToggle() {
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
}