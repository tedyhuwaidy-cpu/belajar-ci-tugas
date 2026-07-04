<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Layanan | Space Laundry</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        /* CSS Khusus untuk Warna Biru Navy */
        .bg-navy {
            background-color: #1c2541 !important; /* Kode warna biru navy */
            color: #ffffff !important;
        }
    </style>
</head>
<body class="bg-light">

    <!-- Navbar -->
    <!-- Mengganti bg-dark menjadi bg-navy -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-navy mb-4 py-3 shadow-sm">
        <div class="container">
            <!-- Ikon logo telah dihapus, hanya menyisakan teks -->
            <a class="navbar-brand fw-bold" href="<?= base_url('/'); ?>">Space Laundry</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav align-items-center">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/'); ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('harga'); ?>">Daftar Harga</a></li>
                    <li class="nav-item"><a class="nav-link active fw-bold" href="<?= base_url('layanan'); ?>">Kelola Layanan</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('pesanan'); ?>">Pesanan</a></li>
                    <li class="nav-item ms-lg-3 mt-2 mt-lg-0">
                        <a class="btn btn-outline-danger btn-sm px-3" href="<?= base_url('logout'); ?>">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Daftar Jasa & Layanan</h2>
            <div>
                <!-- Tombol Cetak PDF dan Tambah Layanan -->
                <a href="<?= base_url('layanan/cetak_pdf'); ?>" class="btn btn-danger fw-bold me-2">
                    <i class="bi bi-filetype-pdf me-1"></i> Cetak PDF
                </a>
                <a href="<?= base_url('layanan/tambah'); ?>" class="btn btn-primary fw-bold">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Layanan
                </a>
            </div>
        </div>

        <!-- Pesan Notifikasi (Jika ada pesan sukses tambah/ubah data) -->
        <?php if (session()->getFlashdata('pesan')) : ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <?= session()->getFlashdata('pesan'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Tabel Layanan -->
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <!-- Mengganti tabel header gelap menjadi bg-navy -->
                        <thead class="bg-navy">
                            <tr>
                                <th class="ps-3 py-3 border-0">#</th>
                                <th class="py-3 border-0">Nama Layanan</th>
                                <th class="py-3 border-0">Harga</th>
                                <th class="py-3 border-0">Estimasi Waktu</th>
                                <th class="py-3 border-0 w-25">Deskripsi</th>
                                <th class="text-center pe-3 py-3 border-0">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($layanan)): ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">Data layanan belum tersedia.</td>
                                </tr>
                            <?php else: ?>
                                <?php $i = 1; foreach($layanan as $l): ?>
                                <tr>
                                    <td class="ps-3"><?= $i++; ?></td>
                                    
                                    <td class="fw-bold"><?= $l['nama_layanan']; ?></td>
                                    
                                    <td class="text-secondary">Rp <?= number_format($l['harga'], 0, ',', '.'); ?></td>
                                    
                                    <td>
                                        <!-- Menampilkan Badge Info untuk Waktu -->
                                        <span class="badge bg-info text-dark">
                                            <?= isset($l['estimasi_waktu']) ? $l['estimasi_waktu'] : 'Reguler'; ?>
                                        </span>
                                    </td>
                                    
                                    <td class="text-muted small">
                                        <?= isset($l['deskripsi']) ? $l['deskripsi'] : 'Layanan cuci lipat premium.'; ?>
                                    </td>
                                    
                                    <td class="text-center pe-3">
                                        <a href="<?= base_url('layanan/ubah/'.$l['id']); ?>" class="btn btn-sm btn-warning text-dark border-0">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="<?= base_url('layanan/hapus/'.$l['id']); ?>" class="btn btn-sm btn-danger border-0" onclick="return confirm('Yakin ingin menghapus layanan ini?');">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>