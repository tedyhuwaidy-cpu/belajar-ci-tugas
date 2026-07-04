<?php

namespace App\Controllers;

use App\Models\PesananModel;
use App\Models\LayananModel;

class Pesanan extends BaseController
{
    protected $pesananModel;
    protected $layananModel;

    public function __construct()
    {
        $this->pesananModel = new PesananModel();
        $this->layananModel = new LayananModel();
    }

    // Tampil Data (READ)
    public function index()
    {
        $data = [
            'title'   => 'Daftar Pesanan | Space Laundry',
            'pesanan' => $this->pesananModel->getPesanan()
        ];
        return view('pesanan/v_index', $data);
    }

    // Form Tambah / Order (CREATE)
    public function tambah()
    {
        session();
        $data = [
            'title'      => 'Buat Pesanan Baru | Space Laundry',
            'layanan'    => $this->layananModel->findAll(),
            'validation' => \Config\Services::validation()
        ];
        return view('pesanan/v_tambah', $data);
    }

    // Proses Simpan dari Keranjang ke Database
    public function simpan()
    {
        // 1. Ambil data keranjang dari session
        $cart = session()->get('keranjang');
        
        if (empty($cart)) {
            session()->setFlashdata('pesan', 'Keranjang masih kosong!');
            return redirect()->to(base_url('pesanan/tambah'));
        }

        // 2. Validasi input nama dan nomor HP dari form checkout
        $rules = [
            'nama_pelanggan' => 'required',
            'no_hp'          => 'required|numeric'
        ];

        if (!$this->validate($rules)) {
            session()->setFlashdata('pesan', 'Pastikan Nama dan Nomor HP telah diisi dengan benar!');
            return redirect()->to(base_url('pesanan/tambah'))->withInput();
        }

        $nama_pelanggan = $this->request->getPost('nama_pelanggan');
        $no_hp = $this->request->getPost('no_hp');

        // 3. Looping data keranjang dan simpan ke database
        foreach ($cart as $item) {
            $this->pesananModel->save([
                'nama_pelanggan' => $nama_pelanggan,
                'no_hp'          => $no_hp,
                'layanan_id'     => $item['id_layanan'],
                'berat'          => $item['qty'],           // Menggunakan qty dari keranjang sebagai berat
                'total_harga'    => $item['subtotal'],      // Menggunakan subtotal dari keranjang
                'status'         => 'Menunggu'              // Status default Anda
            ]);
        }

        // 4. Kosongkan keranjang setelah berhasil checkout
        session()->remove('keranjang');

        // 5. Arahkan ke halaman sukses
        session()->setFlashdata('pesan', 'Pesanan berhasil dibuat!');
        return redirect()->to(base_url('pesanan/sukses'));
    }

    // Halaman Notifikasi Sukses
    public function sukses()
    {
        $data = [
            'title' => 'Pesanan Berhasil | Space Laundry'
        ];
        return view('pesanan/v_sukses', $data);
    }

    // Form Ubah (UPDATE)
    public function ubah($id)
    {
        $data = [
            'title'      => 'Ubah Pesanan | Space Laundry',
            'layanan'    => $this->layananModel->findAll(),
            'pesanan'    => $this->pesananModel->getPesanan($id),
            'validation' => \Config\Services::validation()
        ];
        return view('pesanan/v_ubah', $data);
    }

    // Proses Update
    public function update($id)
    {
        // Kalkulasi ulang total harga
        $layanan_id = $this->request->getPost('layanan_id');
        $berat = $this->request->getPost('berat');
        $data_layanan = $this->layananModel->find($layanan_id);
        $total_harga = $data_layanan['harga'] * $berat;

        $this->pesananModel->update($id, [
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'no_hp'          => $this->request->getPost('no_hp'),
            'layanan_id'     => $layanan_id,
            'berat'          => $berat,
            'total_harga'    => $total_harga,
            'status'         => $this->request->getPost('status')
        ]);

        session()->setFlashdata('pesan', 'Data pesanan berhasil diperbarui.');
        return redirect()->to(base_url('pesanan'));
    }

    // Hapus (DELETE)
    public function hapus($id)
    {
        $this->pesananModel->delete($id);
        session()->setFlashdata('pesan', 'Pesanan berhasil dibatalkan/dihapus.');
        return redirect()->to(base_url('pesanan'));
    }

    // Fungsi untuk memasukkan item ke keranjang (session)
    public function tambah_keranjang()
    {
        $cart = session()->get('keranjang');
        if (!$cart) {
            $cart = [];
        }

        $harga = $this->request->getPost('harga');
        $qty = $this->request->getPost('qty');

        $item = [
            'id_layanan'   => $this->request->getPost('id_layanan'),
            'nama_layanan' => $this->request->getPost('nama_layanan'),
            'harga'        => $harga,
            'qty'          => $qty,
            'subtotal'     => $harga * $qty
        ];

        $cart[] = $item;
        session()->set('keranjang', $cart);

        return redirect()->to('pesanan/tambah')->with('pesan', 'Layanan ditambahkan ke keranjang!');
    }

    // Fungsi untuk menghapus salah satu item di keranjang
    public function hapus_keranjang($id)
    {
        $cart = session()->get('keranjang');
        
        if (isset($cart[$id])) {
            unset($cart[$id]);
        }
        
        $cart = array_values($cart);
        session()->set('keranjang', $cart);

        return redirect()->to('pesanan/tambah');
    }
}