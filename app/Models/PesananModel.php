<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananModel extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';
    protected $allowedFields = [
        'nama_pelanggan', 'keterangan', 'jumlah', 'tanggal_pengambilan',
        'total_biaya', 'jumlah_bayar', 'sisa_bayar', 'status'
    ];

    public function getTotalPemasukanByTanggal($tanggal)
    {
        return $this->selectSum('total_biaya')
                    ->where('tanggal_pengambilan', $tanggal)
                    ->first()['total_biaya'] ?? 
                    0;
    }
   public function getTotalPesananHariIni()
{
    $today = date('Y-m-d');
    return $this->where('tanggal_pengambilan', $today)->countAllResults();
}
public function getMenuTerlaris()
{
    return $this->select('keterangan, COUNT(*) AS total')
        ->groupBy('keterangan')
        ->orderBy('total', 'DESC')
        ->limit(1)
        ->get()
        ->getRow();
}

}