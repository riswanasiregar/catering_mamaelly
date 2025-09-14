<?php

namespace App\Models;

use CodeIgniter\Model;

class KeuanganModel extends Model
{
    protected $table = 'keuangan';
    protected $primaryKey = 'id_keuangan';
    protected $allowedFields = ['tanggal', 'kategori', 'jumlah'];

    public function getTotalPengeluaranByTanggal($tanggal)
    {
        return $this->selectSum('jumlah')
                    ->where('tanggal', $tanggal)
                    ->first()['jumlah'] ?? 0;
    }
}
