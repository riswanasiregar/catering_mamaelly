<?php

namespace App\Controllers;

use App\Models\PesananModel;
use App\Models\MenuModel;
use App\Models\PelangganModel;

class PesananController extends BaseController
{
    protected $pesananModel;
    protected $menuModel;
    protected $pelangganModel;

    public function __construct()
    {
        $this->pesananModel = new PesananModel();
        $this->menuModel = new MenuModel();
        $this->pelangganModel = new PelangganModel();
    }

    public function index()
{
    $data = [
        'title' => 'Data Pesanan',
        'pesanan' => $this->pesananModel->orderBy('id_pesanan', 'DESC')->findAll(),
        'menu' => $this->menuModel->orderBy('nama_item', 'ASC')->findAll(),
        'editData' => null, // default kosong
    ];

    return view('pesanan', $data);
}


    public function simpan()
    {
        $request = $this->request;

        $nama_pelanggan = $request->getPost('nama_pelanggan');
        $alamat         = $request->getPost('alamat');
        $no_hp          = $request->getPost('no_hp');
        $keterangan     = $request->getPost('keterangan');
        $jumlah         = (int) $request->getPost('jumlah');
        $harga_item     = (int) $request->getPost('harga_item');
        $jumlah_bayar   = (int) $request->getPost('jumlah_bayar');
        $tanggal        = $request->getPost('tanggal_pengambilan');
        $metode         = $request->getPost('metode_bayar');

        $total_biaya = $jumlah * $harga_item;
        $sisa_bayar  = $total_biaya - $jumlah_bayar;
        $status      = $sisa_bayar <= 0 ? 'Lunas' : 'Belum Lunas';

        // Cek pelanggan, tambahkan jika belum ada
        $pelanggan = $this->pelangganModel->where('nama_pelanggan', $nama_pelanggan)->first();
        if (!$pelanggan) {
            $this->pelangganModel->save([
                'nama_pelanggan' => $nama_pelanggan,
                'alamat' => $alamat,
                'no_hp' => $no_hp,
            ]);
        }

        // Simpan pesanan
        $this->pesananModel->save([
            'nama_pelanggan' => $nama_pelanggan,
            'keterangan' => $keterangan,
            'jumlah' => $jumlah,
            'tanggal_pengambilan' => $tanggal,
            'metode_bayar' => $metode,
            'total_biaya' => $total_biaya,
            'jumlah_bayar' => $jumlah_bayar,
            'sisa_bayar' => $sisa_bayar,
            'status' => $status,
        ]);

        session()->setFlashdata('sukses', 'Pesanan berhasil disimpan.');
        return redirect()->to('/pesanan');
    }

   public function edit($id)
{
    $pesanan = $this->pesananModel->find($id);
    
    // Ambil data pelanggan berdasarkan nama
    $pelanggan = $this->pelangganModel
        ->where('nama_pelanggan', $pesanan['nama_pelanggan'])
        ->first();

    $data = [
        'title' => 'Edit Pesanan',
        'pesanan' => $this->pesananModel->orderBy('id_pesanan', 'DESC')->findAll(),
        'menu' => $this->menuModel->orderBy('nama_item', 'ASC')->findAll(),
        'editData' => $pesanan,
        'pelanggan' => $pelanggan, // kirim juga ke view
    ];

    return view('pesanan', $data);
}


public function update($id)
{
    $request = $this->request;

    $nama_pelanggan = $request->getPost('nama_pelanggan');
    $alamat         = $request->getPost('alamat');
    $no_hp          = $request->getPost('no_hp');
    $keterangan     = $request->getPost('keterangan');
    $jumlah         = (int) $request->getPost('jumlah');
    $harga_item     = (int) $request->getPost('harga_item');
    $jumlah_bayar   = (int) $request->getPost('jumlah_bayar');
    $tanggal        = $request->getPost('tanggal_pengambilan');
    $metode         = $request->getPost('metode_bayar');

    $total_biaya = $jumlah * $harga_item;
    $sisa_bayar  = $total_biaya - $jumlah_bayar;
    $status      = $sisa_bayar <= 0 ? 'Lunas' : 'Belum Lunas';

    // Update data pesanan
    $this->pesananModel->update($id, [
        'nama_pelanggan' => $nama_pelanggan,
        'keterangan' => $keterangan,
        'jumlah' => $jumlah,
        'tanggal_pengambilan' => $tanggal,
        'metode_bayar' => $metode,
        'total_biaya' => $total_biaya,
        'jumlah_bayar' => $jumlah_bayar,
        'sisa_bayar' => $sisa_bayar,
        'status' => $status,
    ]);

    // Update data pelanggan
    $pelanggan = $this->pelangganModel
        ->where('nama_pelanggan', $nama_pelanggan)
        ->first();

    if ($pelanggan) {
        $this->pelangganModel->update($pelanggan['id_pelanggan'], [
            'alamat' => $alamat,
            'no_hp' => $no_hp,
        ]);
    }

    session()->setFlashdata('sukses', 'Pesanan berhasil diperbarui.');
    return redirect()->to('/pesanan');
}


    public function delete($id)
    {
        $this->pesananModel->delete($id);
        session()->setFlashdata('sukses', 'Data pesanan berhasil dihapus.');
        return redirect()->to('/pesanan');
    }
}