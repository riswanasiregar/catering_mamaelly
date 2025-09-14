<?php
namespace App\Models;

use CodeIgniter\Model;

class DashboardOwnerModel extends Model
{
    protected $db;

    public function __construct()
    {
        parent::__construct();
        $this->db = \Config\Database::connect();
    }

    public function getTotalProduk()
    {
        return $this->db->table('menu')->countAll();
    }

    public function getTotalPesananHariIni()
    {
        return $this->db->table('pesanan')->where('tanggal_pengambilan', date('Y-m-d'))->countAllResults();
    }

    public function getJumlahPelanggan()
    {
        return $this->db->table('pelanggan')->countAll();
    }

    public function getPendapatanHariIni()
    {
        return $this->db->table('pesanan')->selectSum('jumlah_bayar')->where('tanggal_pengambilan', date('Y-m-d'))->get()->getRow()->jumlah_bayar ?? 0;
    }

    public function getPendapatanMingguan()
    {
        $mingguLalu = date('Y-m-d', strtotime('-7 days'));
        return $this->db->table('pesanan')->selectSum('jumlah_bayar')->where('tanggal_pengambilan >=', $mingguLalu)->get()->getRow()->jumlah_bayar ?? 0;
    }

    public function getMenuTerlaris()
    {
        return $this->db->table('pesanan')
            ->select('keterangan, COUNT(*) as total')
            ->groupBy('keterangan')
            ->orderBy('total', 'DESC')
            ->limit(1)
            ->get()
            ->getRow();
    }

    public function getPemasukanTanggal($tanggal)
    {
        return $this->db->table('pesanan')
            ->selectSum('jumlah_bayar')
            ->where('tanggal_pengambilan', $tanggal)
            ->get()
            ->getRow()
            ->jumlah_bayar ?? 0;
    }

    public function getPengeluaranTanggal($tanggal)
    {
        return $this->db->table('keuangan')
            ->selectSum('jumlah')
            ->where('tanggal', $tanggal)
            ->get()
            ->getRow()
            ->jumlah ?? 0;
    }
}
