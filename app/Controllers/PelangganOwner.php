<?php

namespace App\Controllers;

use App\Models\PelangganModel;

class PelangganOwner extends BaseController
{
    public function index()
    {
        $model = new PelangganModel();
        $keyword = $this->request->getGet('keyword');

        if ($keyword) {
            $data['pelanggan'] = $model
                ->like('nama_pelanggan', $keyword)
                ->orderBy('id_pelanggan', 'DESC')
                ->findAll();
        } else {
            $data['pelanggan'] = $model
                ->orderBy('id_pelanggan', 'DESC')
                ->findAll();
        }

        return view('pelanggan_owner', $data);
    }
}
