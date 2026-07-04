<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pesanan | Space Laundry</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        /* CSS Khusus untuk Warna Biru Navy */
        .bg-navy {
            background-color: #1c2541 !important; 
            color: #ffffff !important;
        }
    </style>
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-navy mb-4 py-3 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('/'); ?>">Space Laundry</a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('layanan'); ?>">Layanan</a></li>
                    <li class="nav-item"><a class="nav-link active fw-bold" href="<?= base_url('pesanan'); ?>">Pesanan</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">Manajemen Pesanan</h2>
            <a href="<?= base_url('pesanan/tambah'); ?>" class="btn btn-primary fw-bold">
                <i class="bi bi-cart-plus me-1"></i> Buat Order Baru
            </a>
        </div>

        <!-- Pesan Notifikasi -->
        <?php if (session()->getFlashdata('pesan')) : ?>
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <?= session()->getFlashdata('pesan'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Tabel Pesanan -->
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead class="bg-navy">
                            <tr>
                                <th class="ps-3 py-3 border-0">Tgl Order</th>
                                <th class="py-3 border-0">Pelanggan</th>
                                <!-- Kolom No. HP Ditambahkan di sini -->
                                <th class="py-3 border-0">No. HP</th>
                                <th class="py-3 border-0">Layanan</th>
                                <th class="py-3 border-0">Berat</th>
                                <th class="py-3 border-0">Total Harga</th>
                                <th class="py-3 border-0">Status</th>
                                <th class="text-center pe-3 py-3 border-0">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(empty($pesanan)): ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">Data pesanan belum tersedia.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach($pesanan as $p): ?>
                                <tr>
                                    <td class="ps-3"><?= date('d M Y', strtotime($p['created_at'] ?? 'now')) ?></td>
                                    
                                    <td class="fw-bold"><?= $p['nama_pelanggan']; ?></td>
                                    
                                    <!-- Menampilkan data No HP dari database -->
                                    <td class="text-muted"><?= isset($p['no_hp']) && !empty($p['no_hp']) ? $p['no_hp'] : '-'; ?></td>
                                    
                                    <td><?= isset($p['nama_layanan']) ? $p['nama_layanan'] : 'Cuci Kiloan'; ?></td>
                                    
                                    <td><?= number_format($p['berat'], 2, '.', ''); ?> Kg</td>
                                    
                                    <td class="text-success fw-bold">Rp <?= number_format($p['total_harga'], 0, ',', '.'); ?></td>
                                    
                                    <td>
                                        <span class="badge bg-secondary"><?= $p['status']; ?></span>
                                    </td>
                                    
                                    <td class="text-center pe-3">
                                        <a href="<?= base_url('pesanan/ubah/'.$p['id']); ?>" class="btn btn-sm btn-warning text-white">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="<?= base_url('pesanan/hapus/'.$p['id']); ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data ini?');">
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