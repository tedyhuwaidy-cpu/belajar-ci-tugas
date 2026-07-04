<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda | Space Laundry</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <!-- Google Fonts: Orbitron (Judul) & Poppins (Teks) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Kustomisasi CSS Tema Space / Futuristik -->
    <style>
        :root {
            --dark-blue: #0b132b;    /* Biru sangat gelap untuk background utama */
            --navy: #1c2541;         /* Biru navy untuk elemen sekunder */
            --cyan: #00e5ff;         /* Cyan menyala untuk aksen */
            --white: #ffffff;
            --text-muted: #a0aec0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--dark-blue);
            color: var(--white);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        /* Mengaplikasikan Font Orbitron khusus untuk Judul */
        h1, h2, h3, h4, h5, h6, .navbar-brand, .font-orbitron {
            font-family: 'Orbitron', sans-serif;
        }

        /* Styling Navbar */
        .navbar {
            background-color: rgba(11, 19, 43, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 229, 255, 0.2);
        }
        
        .navbar-brand {
            color: var(--cyan) !important;
            font-size: 1.5rem;
            letter-spacing: 1px;
            text-shadow: 0 0 10px rgba(0, 229, 255, 0.3);
        }

        .nav-link {
            color: var(--white) !important;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover, .nav-link.active {
            color: var(--cyan) !important;
            text-shadow: 0 0 8px rgba(0, 229, 255, 0.5);
        }

        /* Warna Teks Kustom */
        .text-cyan {
            color: var(--cyan) !important;
        }

        /* Tombol Futuristik */
        .btn-cyan {
            background-color: var(--cyan);
            color: var(--dark-blue);
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            border: 2px solid var(--cyan);
            border-radius: 8px;
            padding: 12px 28px;
            box-shadow: 0 0 15px rgba(0, 229, 255, 0.4);
            transition: all 0.3s ease;
        }

        .btn-cyan:hover {
            background-color: transparent;
            color: var(--cyan);
            box-shadow: 0 0 25px rgba(0, 229, 255, 0.6);
            transform: translateY(-3px);
        }

        .btn-outline-cyan {
            background-color: transparent;
            color: var(--cyan);
            font-weight: 600;
            border: 2px solid var(--cyan);
            border-radius: 8px;
            padding: 12px 28px;
            transition: all 0.3s ease;
        }

        .btn-outline-cyan:hover {
            background-color: var(--cyan);
            color: var(--dark-blue);
            box-shadow: 0 0 15px rgba(0, 229, 255, 0.4);
        }

        /* Kartu Fitur */
        .feature-card {
            background-color: rgba(28, 37, 65, 0.6);
            border: 1px solid rgba(0, 229, 255, 0.1);
            border-radius: 16px;
            padding: 30px 20px;
            backdrop-filter: blur(5px);
            transition: all 0.4s ease;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            border-color: var(--cyan);
            box-shadow: 0 10px 30px rgba(0, 229, 255, 0.15);
        }

        .feature-icon {
            font-size: 3rem;
            color: var(--cyan);
            margin-bottom: 20px;
            text-shadow: 0 0 15px rgba(0, 229, 255, 0.4);
        }

        /* Hero Section */
        .hero-section {
            padding: 80px 0;
            flex-grow: 1;
            display: flex;
            align-items: center;
        }

        .glow-text {
            text-shadow: 0 0 20px rgba(0, 229, 255, 0.5);
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top py-3">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="<?= base_url('/'); ?>">
                <!-- Ikon Kapsul Kecil untuk Navbar -->
                <i class="bi bi-capsule me-2 fs-3"></i>SPACE LAUNDRY
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list text-cyan fs-2"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link active" href="<?= base_url('/'); ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('harga'); ?>">Daftar Harga</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('pesanan/tambah'); ?>">Buat Pesanan</a></li>
                </ul>
                <div class="d-flex">
                    <a href="<?= base_url('login'); ?>" class="btn btn-outline-cyan btn-sm px-4 rounded-pill">
                        <i class="bi bi-shield-lock-fill me-1"></i> Login </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center flex-column-reverse flex-lg-row text-center text-lg-start">
                
                <!-- Teks Utama -->
                <div class="col-lg-7 mt-5 mt-lg-0">
                    <h5 class="text-cyan fw-bold tracking-wide mb-3" style="letter-spacing: 3px;">#1 FUTURISTIC LAUNDRY</h5>
                    <h1 class="display-3 fw-bold glow-text mb-4">
                        CUCIAN BERSIH <br> 
                        SECEPAT <span class="text-cyan">KAPSUL</span>
                    </h1>
                    <p class="lead mb-5" style="color: var(--text-muted); font-size: 1.1rem; max-width: 600px; margin: 0 auto 0 0;">
                        Tinggalkan cara lama. Sistem otomatis kapsul mesin cuci kami memastikan pakaian Anda ditangani dengan presisi tinggi, bersih sempurna, dan wangi yang tahan lama.
                    </p>
                    <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                        <a href="<?= base_url('pesanan/tambah'); ?>" class="btn btn-cyan btn-lg">
                            <i class="bi bi-play-circle-fill me-2"></i> Mulai Transaksi
                        </a>
                        <a href="<?= base_url('harga'); ?>" class="btn btn-outline-cyan btn-lg">
                            <i class="bi bi-tags me-2"></i> Lihat Harga
                        </a>
                    </div>
                </div>

                

                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="container pb-5 mb-5">
        <div class="row g-4 text-center">
            <!-- Fitur 1 -->
            <div class="col-md-4">
                <div class="feature-card h-100">
                    <i class="bi bi-fan feature-icon" style="display: inline-block; animation: spin 4s linear infinite;"></i>
                    <h4 class="fw-bold mb-3">Sirkulasi Udara Aktif</h4>
                    <p style="color: var(--text-muted); font-size: 0.95rem;">Proses pengeringan menggunakan udara bertekanan untuk menjaga serat kain tetap lembut.</p>
                </div>
            </div>
            <!-- Fitur 2 -->
            <div class="col-md-4">
                <div class="feature-card h-100">
                    <i class="bi bi-stars feature-icon"></i>
                    <h4 class="fw-bold mb-3">Teknologi Nano</h4>
                    <p style="color: var(--text-muted); font-size: 0.95rem;">Membersihkan noda membandel hingga ke serat kain terdalam dengan deterjen anti-bakteri.</p>
                </div>
            </div>
            <!-- Fitur 3 -->
            <div class="col-md-4">
                <div class="feature-card h-100">
                    <i class="bi bi-shield-check feature-icon"></i>
                    <h4 class="fw-bold mb-3">Keamanan Data</h4>
                    <p style="color: var(--text-muted); font-size: 0.95rem;">Riwayat transaksi dan data pelanggan Anda dienkripsi penuh di dalam database canggih kami.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="mt-auto py-4 text-center" style="background-color: var(--navy); border-top: 1px solid rgba(0, 229, 255, 0.1);">
        <p class="mb-0 text-muted small">&copy; <?= date('Y'); ?> <span class="text-cyan font-orbitron">SPACE LAUNDRY</span>. All Systems Nominal.</p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Animasi CSS tambahan untuk icon fan -->
    <style>
        @keyframes spin { 100% { transform: rotate(360deg); } }
    </style>
</body>
</html>