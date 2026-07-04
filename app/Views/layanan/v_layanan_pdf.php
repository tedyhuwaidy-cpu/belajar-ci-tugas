<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Layanan - Space Laundry</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 0;
            color: #0d6efd;
            letter-spacing: 1px;
        }
        .header p {
            margin: 5px 0 0 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #999;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="header">
        <h2>SPACE LAUNDRY</h2>
        <p>Laporan Data Layanan & Daftar Harga</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="40%">Nama Layanan</th>
                <th width="25%">Estimasi Waktu</th>
                <th width="30%">Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($layanan)): ?>
                <?php $no = 1; foreach($layanan as $row): ?>
                <tr>
                    <td class="text-center"><?= $no++; ?></td>
                    <td><?= $row['nama_layanan']; ?></td>
                    <td><?= $row['estimasi_waktu']; ?></td>
                    <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">Belum ada data layanan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

</body>
</html>