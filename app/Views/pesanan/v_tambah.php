<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pesanan | Space Laundry</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Google Fonts: Orbitron & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@500;700;900&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Kustomisasi CSS Tema Space -->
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
        }

        .font-orbitron {
            font-family: 'Orbitron', sans-serif;
        }

        /* Navbar Sederhana Futuristik */
        .navbar-custom {
            background-color: rgba(11, 19, 43, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 229, 255, 0.2);
        }

        /* Gaya Kartu Transparan (Glassmorphism) */
        .glass-card {
            background-color: rgba(28, 37, 65, 0.7);
            border: 1px solid rgba(0, 229, 255, 0.15);
            border-radius: 16px;
            backdrop-filter: blur(8px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .glass-header {
            background: rgba(0, 229, 255, 0.1);
            border-bottom: 1px solid rgba(0, 229, 255, 0.2);
            color: var(--cyan);
            font-family: 'Orbitron', sans-serif;
            letter-spacing: 1px;
        }

        /* Input Form Gelap */
        .form-control, .form-select, .input-group-text {
            background-color: rgba(11, 19, 43, 0.8) !important;
            border: 1px solid rgba(0, 229, 255, 0.3) !important;
            color: var(--white) !important;
        }

        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 15px rgba(0, 229, 255, 0.3) !important;
            border-color: var(--cyan) !important;
        }

        /* Agar opsi di dalam dropdown tetap bisa dibaca */
        option {
            background-color: var(--navy);
            color: var(--white);
        }

        /* Tabel Kustom */
        .table {
            color: var(--white);
            border-color: rgba(0, 229, 255, 0.15);
            margin-bottom: 0;
        }
        
        .table thead th {
            background-color: rgba(0, 229, 255, 0.05) !important;
            color: var(--cyan) !important;
            font-family: 'Orbitron', sans-serif;
            border-bottom: 2px solid rgba(0, 229, 255, 0.3);
            font-weight: 500;
            letter-spacing: 1px;
        }

        .table td {
            background-color: transparent !important;
            vertical-align: middle;
        }

        /* Tombol */
        .btn-cyan {
            background-color: var(--cyan);
            color: var(--dark-blue);
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 0 15px rgba(0, 229, 255, 0.3);
        }
        .btn-cyan:hover {
            background-color: #00b8cc;
            transform: translateY(-2px);
        }

        .btn-outline-danger-custom {
            color: #ff4d4d;
            border: 1px solid rgba(255, 77, 77, 0.5);
            background: transparent;
            transition: all 0.3s;
        }
        .btn-outline-danger-custom:hover {
            background: rgba(255, 77, 77, 0.1);
            color: #ff4d4d;
            box-shadow: 0 0 10px rgba(255, 77, 77, 0.4);
        }

        .glow-text {
            text-shadow: 0 0 15px rgba(0, 229, 255, 0.5);
        }
    </style>
</head>
<body>

    <!-- Navbar Sederhana -->
    <nav class="navbar navbar-dark navbar-custom mb-5 py-3 sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold font-orbitron d-flex align-items-center" href="<?= base_url('/'); ?>">
                <i class="bi bi-capsule me-2 fs-4 text-cyan"></i> SPACE LAUNDRY
            </a>
            <!-- Tombol Kembali yang Anda minta -->
            <a href="<?= base_url('pesanan'); ?>" class="btn btn-outline-light btn-sm rounded-pill px-3" style="border-color: rgba(255,255,255,0.2);">
                <i class="bi bi-arrow-left me-1"></i> Kembali ke Pesanan
            </a>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="d-flex align-items-center mb-4">
            <i class="bi bi-cart-plus-fill fs-2 text-cyan me-3" style="filter: drop-shadow(0 0 10px rgba(0,229,255,0.5));"></i>
            <h2 class="fw-bold font-orbitron text-white mb-0 glow-text">Panel Keranjang Pesanan</h2>
        </div>

        <!-- Pesan Notifikasi -->
        <?php if (session()->getFlashdata('pesan')) : ?>
            <div class="alert alert-success alert-dismissible fade show" style="background: rgba(0, 255, 136, 0.1); border: 1px solid rgba(0, 255, 136, 0.4); color: #00ff88; border-radius: 12px;" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> <?= session()->getFlashdata('pesan'); ?>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- BAGIAN 1: FORM TAMBAH KE KERANJANG -->
            <div class="col-lg-4">
                <div class="glass-card">
                    <div class="glass-header p-3 fw-bold">
                        <i class="bi bi-crosshair me-2"></i> Pilih Layanan
                    </div>
                    <div class="card-body p-4">
                        <form action="<?= base_url('pesanan/tambah_keranjang'); ?>" method="post">
                            
                            <div class="mb-4">
                                <label class="form-label text-muted small fw-semibold">PARAMETER LAYANAN</label>
                                <select class="form-select" id="id_layanan" name="id_layanan" onchange="isiOtomatis()" required>
                                    <option value="">-- Inisialisasi Pilihan --</option>
                                    <?php foreach($layanan as $l): ?>
                                        <option value="<?= $l['id']; ?>" data-nama="<?= $l['nama_layanan']; ?>" data-harga="<?= $l['harga']; ?>">
                                            <?= $l['nama_layanan']; ?> - Rp <?= number_format($l['harga'], 0, ',', '.'); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <input type="hidden" name="nama_layanan" id="nama_layanan">
                            <input type="hidden" name="harga" id="harga">

                            <div class="mb-4">
                                <label class="form-label text-muted small fw-semibold">MASSA (KG / PCS)</label>
                                <div class="input-group">
                                    <span class="input-group-text border-end-0"><i class="bi bi-box-seam text-cyan"></i></span>
                                    <input type="number" class="form-control border-start-0" name="qty" min="1" value="1" required>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-cyan w-100 rounded-pill mt-2">
                                <i class="bi bi-cart-plus-fill me-1"></i> Tambah pesanan
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- BAGIAN 2: TABEL KERANJANG BELANJA -->
            <div class="col-lg-8">
                <div class="glass-card">
                    <div class="glass-header p-3 fw-bold d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-cart3 me-2"></i>  Keranjang</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table align-middle">
                                <thead>
                                    <tr>
                                        <th class="ps-4">LAYANAN</th>
                                        <th>HARGA</th>
                                        <th>QTY</th>
                                        <th>SUBTOTAL</th>
                                        <th class="text-center pe-4">AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $keranjang = session()->get('keranjang');
                                    $total_semua = 0;
                                    ?>
                                    
                                    <?php if(empty($keranjang)): ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5" style="color: rgba(255,255,255,0.3);">
                                                <i class="bi bi-cart-x fs-1 mb-2 d-block"></i>
                                                <span class="font-orbitron">KAPASITAS KERANJANG KOSONG</span>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach($keranjang as $index => $item): ?>
                                            <?php $total_semua += $item['subtotal']; ?>
                                            <tr>
                                                <td class="ps-4 fw-medium text-white"><?= $item['nama_layanan']; ?></td>
                                                <td style="color: var(--text-muted);">Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                                                <td><span class="badge rounded-pill px-3 py-2" style="background: rgba(0, 229, 255, 0.2); color: var(--cyan); border: 1px solid rgba(0, 229, 255, 0.4);"><?= $item['qty']; ?></span></td>
                                                <td class="fw-bold text-cyan">Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?></td>
                                                <td class="text-center pe-4">
                                                    <a href="<?= base_url('pesanan/hapus_keranjang/'.$index); ?>" class="btn btn-sm btn-outline-danger-custom rounded-circle" style="padding: 6px 10px;" title="Hapus Item">
                                                        <i class="bi bi-trash3-fill"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Panel Checkout Bawah -->
                        <?php if(!empty($keranjang)): ?>
                        <div class="p-4 rounded-bottom" style="background: rgba(0,0,0,0.2); border-top: 1px solid rgba(0, 229, 255, 0.1);">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="fw-bold text-muted font-orbitron">TOTAL ESTIMASI:</span>
                                <span class="fs-4 fw-bold text-cyan glow-text font-orbitron">Rp <?= number_format($total_semua, 0, ',', '.'); ?></span>
                            </div>

                            <!-- Form Selesaikan Pesanan -->
                            <form action="<?= base_url('pesanan/simpan'); ?>" method="post">
                                <div class="row g-3 align-items-center justify-content-end">
                                    <div class="col-md-4">
                                        <input type="text" name="nama_pelanggan" class="form-control form-control-lg fs-6" placeholder="Nama Pelanggan..." required>
                                    </div>
                                    <div class="col-md-4">
                                        <input type="number" name="no_hp" class="form-control form-control-lg fs-6" placeholder=" No HP..." required>
                                    </div>
                                    <div class="col-md-4 d-grid">
                                        <button type="submit" class="btn btn-cyan btn-lg fw-bold fs-6">
                                            <i class="bi bi-rocket-takeoff-fill me-1"></i> pesan
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script JavaScript untuk mengisi Input Hidden otomatis -->
    <script>
        function isiOtomatis() {
            var select = document.getElementById('id_layanan');
            var nama_layanan = select.options[select.selectedIndex].getAttribute('data-nama');
            var harga = select.options[select.selectedIndex].getAttribute('data-harga');
            
            document.getElementById('nama_layanan').value = nama_layanan;
            document.getElementById('harga').value = harga;
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>