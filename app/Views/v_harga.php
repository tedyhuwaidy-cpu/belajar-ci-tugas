<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Harga | Space Laundry</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --dark-blue: #0b132b;
            --navy: #1c2541;
            --cyan: #00e5ff;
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

        .font-orbitron { font-family: 'Orbitron', sans-serif; }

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

        .pricing-card {
            background-color: rgba(28, 37, 65, 0.7);
            border: 1px solid rgba(0, 229, 255, 0.15);
            border-radius: 20px;
            padding: 40px 30px;
            backdrop-filter: blur(8px);
            transition: all 0.4s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .pricing-card:hover {
            transform: translateY(-15px);
            border-color: var(--cyan);
            box-shadow: 0 15px 40px rgba(0, 229, 255, 0.2);
        }

        .price-tag {
            color: var(--cyan);
            font-size: 2.5rem;
            text-shadow: 0 0 15px rgba(0, 229, 255, 0.4);
            margin: 20px 0;
        }

        .price-tag span {
            font-size: 1rem;
            color: var(--text-muted);
            font-family: 'Poppins', sans-serif;
            text-shadow: none;
        }

        .pricing-features {
            list-style: none;
            padding: 0;
            margin: 30px 0;
            flex-grow: 1;
        }

        .pricing-features li {
            margin-bottom: 15px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
        }

        .pricing-features i {
            color: var(--cyan);
            font-size: 1.2rem;
            margin-right: 12px;
        }

        .btn-outline-cyan {
            background-color: transparent;
            color: var(--cyan);
            font-weight: 600;
            border: 2px solid var(--cyan);
            border-radius: 10px;
            padding: 12px;
            transition: all 0.3s ease;
        }

        .btn-outline-cyan:hover {
            background-color: var(--cyan);
            color: var(--dark-blue);
            box-shadow: 0 0 15px rgba(0, 229, 255, 0.4);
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
                <i class="bi bi-capsule me-2 fs-3"></i>SPACE LAUNDRY
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list text-cyan fs-2"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/'); ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link active" href="<?= base_url('harga'); ?>">Daftar Harga</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('pesanan/tambah'); ?>">Buat Pesanan</a></li>
                </ul>
                <div class="d-flex">
                    <a href="<?= base_url('login'); ?>" class="btn btn-outline-cyan btn-sm px-4 rounded-pill">
                        <i class="bi bi-shield-lock-fill me-1"></i> Admin
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Header Section -->
    <div class="container mt-5 pt-4">
        <div class="text-center mb-5">
            <h1 class="font-orbitron glow-text fw-bold text-white mb-3">Daftar Harga Transparan</h1>
            <p class="lead" style="color: var(--text-muted); max-width: 700px; margin: 0 auto;">Pilih layanan yang paling sesuai dengan kebutuhan Anda. Tanpa biaya tersembunyi.</p>
        </div>

        <!-- Pricing Grid (Dinamis dari Database) -->
        <div class="row g-4 justify-content-center pb-5 mb-5">
            
            <?php if(empty($layanan)): ?>
                <div class="col-12 text-center text-muted">
                    <i class="bi bi-exclamation-circle fs-1 d-block mb-3"></i>
                    <p>Belum ada layanan yang ditambahkan oleh Admin.</p>
                </div>
            <?php else: ?>
                <!-- Looping Data Layanan -->
                <?php foreach($layanan as $l): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="pricing-card">
                        <!-- Nama Layanan dari Database -->
                        <h3 class="font-orbitron text-center fw-bold text-white"><?= $l['nama_layanan']; ?></h3>
                        
                        <!-- DESKRIPSI LANGSUNG DARI DATABASE TANPA TEKS CADANGAN -->
                        <p class="text-center mt-2" style="color: var(--text-muted); font-size: 0.9rem;">
                            <?= $l['deskripsi']; ?>
                        </p>
                        
                        <!-- Harga dari Database -->
                        <div class="price-tag font-orbitron fw-bold text-center">
                            Rp <?= number_format($l['harga'], 0, ',', '.'); ?>
                        </div>
                        
                        <hr style="border-color: rgba(0,229,255,0.2);">
                        
                        <ul class="pricing-features">
                            <li><i class="bi bi-clock-history"></i> Estimasi: 
                                <strong class="text-white ms-2"><?= $l['estimasi_waktu']; ?></strong>
                            </li>
                            <li><i class="bi bi-check-circle-fill"></i> Cuci Bersih Maksimal</li>
                            <li><i class="bi bi-check-circle-fill"></i> Setrika Rapi Instan</li>
                        </ul>
                        
                        <a href="<?= base_url('pesanan/tambah'); ?>" class="btn btn-outline-cyan w-100">Pilih Layanan Ini</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>

        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-auto py-4 text-center" style="background-color: var(--navy); border-top: 1px solid rgba(0, 229, 255, 0.1);">
        <p class="mb-0 text-muted small">&copy; <?= date('Y'); ?> <span class="text-cyan font-orbitron">SPACE LAUNDRY</span>. All Systems Nominal.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>