<?php

namespace App\Controllers;
use App\Models\BahanBakuModel;
use CodeIgniter\Controller;

class BahanBaku extends Controller
{
    protected $model;
    public function __construct()
    {
        $this->model = new BahanBakuModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        $data['bahanbaku'] = $this->model->search($keyword);
        return view('bahan_baku', $data);
    }

    public function save()
    {
        $id = $this->request->getPost('id');
        $nama = $this->request->getPost('nama');
        $masuk = (int)$this->request->getPost('masuk') ?? 0;
        $keluar = (int)$this->request->getPost('keluar') ?? 0;

        $existing = $this->model->where('nama_bahan_baku', $nama)->first();

        if ($existing && !$id) {
            // Update existing row
            $dataUpdate = [
                'jumlah_masuk' => $existing['jumlah_masuk'] + $masuk,
                'jumlah_keluar' => $existing['jumlah_keluar'] + $keluar,
                'stok_akhir' => $existing['stok_akhir'] + $masuk - $keluar
            ];
            $this->model->update($existing['id_bahan_baku'], $dataUpdate);
            session()->setFlashdata('pesan', 'Stok bahan baku diperbarui.');
        } else {
            // Tambah data baru atau edit
            $stok_akhir = $masuk - $keluar;
            $data = [
                'nama_bahan_baku' => $nama,
                'jumlah_masuk' => $masuk,
                'jumlah_keluar' => $keluar,
                'stok_akhir' => $stok_akhir,
            ];

            if ($id) {
                $this->model->update($id, $data);
                session()->setFlashdata('pesan', 'Data berhasil diupdate.');
            } else {
                $this->model->insert($data);
                session()->setFlashdata('pesan', 'Data berhasil ditambahkan.');
            }
        }

        return redirect()->to(base_url('bahan_baku'));
    }

    public function edit($id)
    {
        $data['edit'] = $this->model->find($id);
        $data['bahanbaku'] = $this->model->findAll();
        return view('bahan_baku', $data);
    }

    public function delete($id)
    {
        $this->model->delete($id);
        session()->setFlashdata('pesan', 'Data berhasil dihapus.');
        return redirect()->to(base_url('bahan_baku'));
    }
}
