<?php

namespace App\Controllers;

use App\Models\DashboardModel;

class AdminDashboard extends BaseController
{
    public function index()
    {
        $model = new DashboardModel();

        $data = [
            'pesananHariIni'   => $model->getTotalPesananHariIni(),
            'pelanggan'        => $model->getTotalPelanggan(),
            'totalProduk'      => $model->getTotalMenu(),
            'menuTerlaris'     => $model->getMenuTerlaris(),       
            'pesananTerakhir'  => $model->getPesananTerakhir()     
        ];

        return view('dashboard_admin', $data);
    }
}
