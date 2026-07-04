<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator | Space Laundry</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <!-- Google Fonts: Orbitron & Poppins -->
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
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Efek Cahaya di Belakang Kartu Login */
        .ambient-light {
            position: absolute;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(0,229,255,0.15) 0%, rgba(11,19,43,0) 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 0;
            pointer-events: none;
        }

        .font-orbitron {
            font-family: 'Orbitron', sans-serif;
        }

        /* Kartu Kaca Futuristik */
        .login-card {
            background-color: rgba(28, 37, 65, 0.65);
            border: 1px solid rgba(0, 229, 255, 0.2);
            border-radius: 24px;
            padding: 40px;
            backdrop-filter: blur(12px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.5), inset 0 0 20px rgba(0, 229, 255, 0.05);
            width: 100%;
            max-width: 420px;
            z-index: 1;
        }

        .login-icon {
            font-size: 3.5rem;
            color: var(--cyan);
            filter: drop-shadow(0 0 15px rgba(0, 229, 255, 0.6));
            margin-bottom: 15px;
        }

        /* Styling Form Input */
        .input-group-text {
            background-color: rgba(11, 19, 43, 0.8) !important;
            border: 1px solid rgba(0, 229, 255, 0.3) !important;
            border-right: none !important;
            color: var(--cyan) !important;
        }

        .form-control {
            background-color: rgba(11, 19, 43, 0.8) !important;
            border: 1px solid rgba(0, 229, 255, 0.3) !important;
            border-left: none !important;
            color: var(--white) !important;
            padding: 12px 15px;
        }

        .form-control:focus {
            box-shadow: none !important;
            border-color: var(--cyan) !important;
        }

        /* Mengubah warna border icon saat input di-focus */
        .form-control:focus + .input-group-text,
        .input-group:focus-within .input-group-text {
            border-color: var(--cyan) !important;
            box-shadow: inset 0 0 10px rgba(0, 229, 255, 0.1);
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        /* Tombol Cyan */
        .btn-cyan {
            background-color: var(--cyan);
            color: var(--dark-blue);
            font-weight: 600;
            font-family: 'Orbitron', sans-serif;
            border: none;
            border-radius: 12px;
            padding: 14px;
            transition: all 0.3s ease;
            box-shadow: 0 0 20px rgba(0, 229, 255, 0.3);
            letter-spacing: 1px;
        }

        .btn-cyan:hover {
            background-color: #00b8cc;
            transform: translateY(-2px);
            box-shadow: 0 5px 25px rgba(0, 229, 255, 0.5);
        }

        .glow-text {
            text-shadow: 0 0 15px rgba(0, 229, 255, 0.5);
        }

        .link-beranda {
            color: var(--text-muted);
            text-decoration: none;
            transition: all 0.3s;
            font-size: 0.9rem;
        }

        .link-beranda:hover {
            color: var(--cyan);
            text-shadow: 0 0 10px rgba(0, 229, 255, 0.5);
        }
    </style>
</head>
<body>

    <!-- Efek Ambient Cahaya Belakang -->
    <div class="ambient-light"></div>

    <div class="container d-flex justify-content-center">
        <div class="login-card text-center">
            
            <!-- Icon -->
            <i class="bi bi-capsule login-icon d-block"></i>
            
            <!-- Judul -->
            <h2 class="font-orbitron fw-bold glow-text mb-1">Space Laundry</h2>
            <p class="text-muted mb-4 small">SISTEM KENDALI ADMINISTRATOR</p>

            <!-- Pesan Error (Jika Username/Password Salah) -->
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger" style="background: rgba(255, 77, 77, 0.1); border: 1px solid rgba(255, 77, 77, 0.3); color: #ff4d4d; border-radius: 10px; font-size: 0.9rem;">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= session()->getFlashdata('error'); ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('pesan')) : ?>
                <div class="alert alert-success" style="background: rgba(0, 255, 136, 0.1); border: 1px solid rgba(0, 255, 136, 0.3); color: #00ff88; border-radius: 10px; font-size: 0.9rem;">
                    <i class="bi bi-check-circle-fill me-1"></i> <?= session()->getFlashdata('pesan'); ?>
                </div>
            <?php endif; ?>

            <!-- Form Login -->
            <form action="<?= base_url('login/proses'); ?>" method="post">
                
                <div class="mb-3 text-start">
                    <label class="form-label text-muted small fw-semibold">IDENTITAS / USERNAME</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person-bounding-box"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username..." required autofocus>
                    </div>
                </div>

                <div class="mb-4 text-start">
                    <label class="form-label text-muted small fw-semibold">KODE AKSES / PASSWORD</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password..." required>
                    </div>
                </div>

                <button type="submit" class="btn btn-cyan w-100 mb-4">
                    LOGIN <i class="bi bi-box-arrow-in-right ms-1"></i>
                </button>

            </form>

            <!-- Link Kembali -->
            <a href="<?= base_url('/'); ?>" class="link-beranda">
                <i class="bi bi-arrow-left-circle me-1"></i> Kembali ke Beranda Publik
            </a>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>