<?php

namespace App\Controllers;

use App\Models\PelangganModel;

class Pelanggan extends BaseController
{
    protected $pelangganModel;

    public function __construct()
    {
        $this->pelangganModel = new PelangganModel();
        helper(['form', 'url']);
        session();
    }       

    public function index()
    {
        $keyword = $this->request->getGet('keyword');

        if ($keyword) {
            $pelanggan = $this->pelangganModel
                ->like('nama_pelanggan', $keyword)
                ->orderBy('id_pelanggan', 'DESC')
                ->findAll();
        } else {
            $pelanggan = $this->pelangganModel
                ->orderBy('id_pelanggan', 'DESC')
                ->findAll();
        }

        $data = [
            'pelanggan' => $pelanggan,
            'keyword'   => $keyword,
            'edit'      => null 
        ];

        return view('pelanggan', $data);
    }

    public function save()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'nama_pelanggan' => 'required',
            'alamat'         => 'required',
            'no_hp'          => 'required|numeric'
        ];

        $id = $this->request->getPost('id_pelanggan');

        if (!$this->validate($rules)) {
            $pesan = $id
                ? 'Lengkapi data pelanggan sebelum memperbarui.'
                : 'Lengkapi data pelanggan sebelum menambahkan.';

     return redirect()->back()
                ->withInput()
                ->with('errors', $validation->getErrors())
                ->with('warning', $pesan);
        }

        $data = $this->request->getPost();

        if ($id) {
            $this->pelangganModel->update($id, $data);
            session()->setFlashdata('sukses', 'Data pelanggan berhasil diperbarui.');
        } else {
            $this->pelangganModel->save($data);
            session()->setFlashdata('sukses', 'Pelanggan berhasil ditambahkan.');
        }

        return redirect()->to('/pelanggan');
    }

    public function edit($id)
    {
        $dataPelanggan = $this->pelangganModel->find($id);

        if (!$dataPelanggan) {
            session()->setFlashdata('warning', 'Data pelanggan tidak ditemukan.');
            return redirect()->to('/pelanggan');
        }

        $data = [
            'edit'      => $dataPelanggan,
            'pelanggan' => $this->pelangganModel->orderBy('id_pelanggan', 'DESC')->findAll(),
            'keyword'   => ''
        ];

        return view('pelanggan', $data);
    }

    public function delete($id)
    {
        if (!$this->pelangganModel->find($id)) {
            session()->setFlashdata('warning', 'Data pelanggan tidak ditemukan.');
            return redirect()->to('/pelanggan');
        }

        $this->pelangganModel->delete($id);
        session()->setFlashdata('sukses', 'Data pelanggan berhasil dihapus.');
        return redirect()->to('/pelanggan');
    }
}
