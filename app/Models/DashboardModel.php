<?php

namespace App\Models;

use CodeIgniter\Model;

class DashboardModel extends Model
{
    protected $table = 'pesanan'; 

    public function getTotalPesananHariIni()
    {
        $today = date('Y-m-d');
        return $this->db->table('pesanan')
                        ->selectSum('jumlah')
                        ->where('tanggal_pengambilan', $today)
                        ->get()
                        ->getRow()
                        ->jumlah ?? 0;
    }

    public function getTotalPelanggan()
    {
        return $this->db->table('pelanggan')->countAllResults();
    }

    public function getTotalMenu()
    {
        return $this->db->table('menu')->countAllResults();
    }
    public function getMenuTerlaris($limit = 3)
{
    return $this->db->table('pesanan')
        ->select('keterangan as nama_item, COUNT(*) as jumlah')
        ->groupBy('keterangan')
        ->orderBy('jumlah', 'DESC')
        ->limit($limit)
        ->get()
        ->getResultArray();
}

public function getPesananTerakhir($limit = 5)
{
    return $this->db->table('pesanan')
        ->orderBy('tanggal_pengambilan', 'DESC')
        ->limit($limit)
        ->get()
        ->getResultArray();
}

}
