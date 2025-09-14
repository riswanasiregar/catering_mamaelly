<?php

namespace App\Controllers;

use App\Models\PelangganModel;
use App\Models\MenuModel;
use App\Models\PesananModel;
use App\Models\KeuanganModel;
use App\Models\DashboardOwnerModel;

class DashboardOwner extends BaseController
{
    public function index()
    {
        $menuModel          = new MenuModel();
        $pesananModel       = new PesananModel();
        $keuanganModel      = new KeuanganModel();
        $pelangganModel     = new PelangganModel();
        $dashboardOwner     = new DashboardOwnerModel();

        $tanggal            = date('Y-m-d');
        $totalProduk        = $menuModel->getTotalProduk();
        $pesananHariIni     = $pesananModel->getTotalPesananHariIni();
        $pemasukan          = $pesananModel->getTotalPemasukanByTanggal($tanggal) ?? 0;
        $pengeluaran        = $keuanganModel->getTotalPengeluaranByTanggal($tanggal) ?? 0;
        $pendapatanBersih   = $pemasukan - $pengeluaran;
        $pendapatanHarian   = $pendapatanBersih;
        $pendapatanMingguan = $dashboardOwner->getPendapatanMingguan();
        $pelanggan          = $pelangganModel->getTotalPelanggan();
        $menuTerlaris       = $pesananModel->getMenuTerlaris(); 

        return view('dashboard_owner', [
            'tanggal'              => $tanggal,
            'totalProduk'          => $totalProduk,
            'pesananHariIni'       => $pesananHariIni,
            'pemasukan'            => $pemasukan,
            'pengeluaran'          => $pengeluaran,
            'pendapatanBersih'     => $pendapatanBersih,
            'pendapatanHarian'     => $pendapatanHarian,
            'pendapatanMingguan'   => $pendapatanMingguan,
            'pelanggan'            => $pelanggan,
            'menuTerlaris'         => $menuTerlaris, 
        ]);
    
}
public function kalkulator()
{
    $tanggal = $this->request->getGet('tanggal');

    $pesananModel = new \App\Models\PesananModel();
    $keuanganModel = new \App\Models\KeuanganModel();

    $pemasukan = $pesananModel->getTotalPemasukanByTanggal($tanggal) ?? 0;
    $pengeluaran = $keuanganModel->getTotalPengeluaranByTanggal($tanggal) ?? 0;
    $pendapatanBersih = $pemasukan - $pengeluaran;

    return $this->response->setJSON([
        'pemasukan' => (int)$pemasukan,
        'pengeluaran' => (int)$pengeluaran,
        'pendapatan_bersih' => (int)$pendapatanBersih
    ]);
}
}
