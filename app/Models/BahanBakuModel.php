<?php

namespace App\Models;
use CodeIgniter\Model;

class BahanBakuModel extends Model
{
    protected $table = 'bahan_baku';
    protected $primaryKey = 'id_bahan_baku';
    protected $allowedFields = ['nama_bahan_baku', 'jumlah_masuk', 'jumlah_keluar', 'stok_akhir'];

    public function search($keyword = null)
    {
        if (!$keyword) {
            return $this->findAll();
        }

        return $this->like('nama_bahan_baku', $keyword)->findAll();
    }
}
