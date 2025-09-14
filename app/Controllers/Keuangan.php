<?php

namespace App\Controllers;

use App\Models\KeuanganModel;

class Keuangan extends BaseController
{
    protected $keuangan;

    public function __construct()
    {
        $this->keuangan = new KeuanganModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');

        if ($keyword) {
            $this->keuangan
                ->like('kategori', $keyword)
                ->orLike('tanggal', $keyword);
        }

        $data['keuangan'] = $this->keuangan->orderBy('id_keuangan', 'DESC')->findAll();

        return view('keuangan', $data);
    }

    public function create()
    {
        return view('keuangan_tambah');
    }

    public function store()
    {
        $validation = \Config\Services::validation();
        $rules = [
            'tanggal'  => 'required',
            'jumlah'   => 'required|numeric',
            'kategori' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $this->keuangan->insert([
            'tanggal'  => $this->request->getPost('tanggal'),
            'jumlah'   => $this->request->getPost('jumlah'),
            'kategori' => $this->request->getPost('kategori'),
        ]);

        return redirect()->to('/keuangan')->with('sukses', 'Data berhasil disimpan.');
    }
}
