<?php

namespace App\Controllers;

use App\Models\PesananModel;

class PesananOwner extends BaseController
{
    public function index()
    {
        $model = new PesananModel();
        $keyword = $this->request->getGet('keyword');

        if ($keyword) {
            // Pencarian berdasarkan nama_pelanggan atau keterangan menu
            $model->like('nama_pelanggan', $keyword)
                  ->orLike('keterangan', $keyword);
        }

        $data['pesanan'] = $model->orderBy('id_pesanan', 'DESC')->findAll();

        return view('pesanan_owner', $data);
    }
}
