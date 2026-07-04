<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LayananSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'nama_layanan'   => 'Cuci Kiloan Reguler',
                'harga'          => 7000,
                'estimasi_waktu' => '3 Hari',
                'deskripsi'      => 'Cuci lipat rapi untuk pakaian sehari-hari.'
            ],
            [
                'nama_layanan'   => 'Express Space Speed',
                'harga'          => 20000,
                'estimasi_waktu' => '3 Jam',
                'deskripsi'      => 'Cucian selesai secepat kecepatan cahaya.'
            ]
        ];

        $this->db->table('layanan')->insertBatch($data);
    }
}