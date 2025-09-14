<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <style>
   body {
      background-color: #F0E4D3;
      min-height: 100vh;
      font-family: 'Segoe UI', sans-serif;
      color: #333;
    }

    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      width: 250px;
      height: 100vh;
      background: linear-gradient(135deg, #F78DA7, #FFE0B2);
      overflow-y: auto;
      padding-top: 20px;
      z-index: 1000;
    }

    .sidebar .title {
      font-weight: bold;
      text-align: center;
      font-size: 1.3rem;
      margin-bottom: 20px;
    }

    .sidebar a {
      display: block;
      color: #333 !important;
      padding: 12px 20px;
      text-decoration: none;
    }

    .sidebar a:hover {
      background-color: rgba(255, 255, 255, 0.2);
    }

    .content {
      padding: 30px;
      margin-left: 250px;
    }

    .dashboard-header {
      background: linear-gradient(to right, #ffe0b2, #f78da7);
      padding: 15px 25px;
      font-size: 1.8rem;
      font-weight: bold;
      color: #333;
      border-radius: 15px;
      margin-bottom: 30px;
      box-shadow: 0 5px 10px rgba(0,0,0,0.1);
    }

   .card {
  border: none;
  border-radius: 15px;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
  transition: box-shadow 0.3s ease, background-color 0.3s ease;
}

.card:hover {
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.12);
  background-color: #fffaf5;
}


    .card-header {
      background: linear-gradient(to right, #ffe0b2, #f78da7);
      font-weight: bold;
      color: #333;
      border-radius: 15px 15px 0 0;
    }

    .stat-icon {
      font-size: 2rem;
      margin-right: 10px;
      color: #f78da7;
    }
    .logo {
  display: block;
  width: 150px;
  height: auto;
  margin: 0 auto 0px; /
}


    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
      }
      .content {
        margin-left: 0;
      }
    }

  </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <img src="<?= base_url('logo.png') ?>" alt="Logo" class="logo">
  <a href="<?= base_url('dashboard_admin') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="<?= base_url('pesanan') ?>"><i class="bi bi-journal-text"></i> Pesanan</a>
  <a href="<?= base_url('pelanggan') ?>"><i class="bi bi-person"></i> Pelanggan</a>
  <a href="<?= base_url('menuKasir') ?>"><i class="bi bi-card-list"></i> Menu</a>
  <a href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<main class="content">
  <div class="dashboard-header">Dashboard Kasir</div>


  <div class="row mb-4">
    <div class="col-md-4 mb-3">
      <div class="card text-bg-light p-3">
        <div class="d-flex align-items-center">
          <i class="bi bi-box2 stat-icon"></i>
          <div>
            <h6>Total Produk</h6>
            <h4 class="fw-bold"><?= $totalProduk ?></h4>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4 mb-3">
      <div class="card text-bg-light p-3">
        <div class="d-flex align-items-center">
          <i class="bi bi-receipt stat-icon"></i>
          <div>
            <h6>Pesanan Hari Ini</h6>
            <h4 class="fw-bold"><?= $pesananHariIni ?></h4>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4 mb-3">
      <div class="card text-bg-light p-3">
        <div class="d-flex align-items-center">
          <i class="bi bi-people stat-icon"></i>
          <div>
            <h6>Jumlah Pelanggan</h6>
            <h4 class="fw-bold"><?= $pelanggan ?></h4>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Menu Terlaris dan Pesanan Terakhir -->
  <div class="row">
    <div class="col-md-6 mb-4">
      <div class="card">
        <div class="card-header">🔥 Menu Terlaris</div>
        <div class="card-body">
          <?php if (!empty($menuTerlaris)): ?>
            <ul class="list-group">
              <?php foreach ($menuTerlaris as $menu): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                  <?= esc($menu['nama_item']) ?>
                  <span class="badge bg-success rounded-pill"><?= $menu['jumlah'] ?>x</span>
                </li>
              <?php endforeach ?>
            </ul>
          <?php else: ?>
            <p class="text-muted">Belum ada data.</p>
          <?php endif ?>
        </div>
      </div>
    </div>

    <div class="col-md-6 mb-4">
      <div class="card">
        <div class="card-header">🕒 5 Pesanan Terakhir</div>
        <div class="card-body">
          <?php if (!empty($pesananTerakhir)): ?>
            <ul class="list-group">
              <?php foreach ($pesananTerakhir as $ps): ?>
                <li class="list-group-item">
                  <div class="d-flex justify-content-between">
                    <span><?= esc($ps['nama_pelanggan']) ?> - <strong><?= esc($ps['keterangan']) ?></strong></span>
                    <small class="text-muted"><?= date('d M Y', strtotime($ps['tanggal_pengambilan'])) ?></small>
                  </div>
                </li>
              <?php endforeach ?>
            </ul>
          <?php else: ?>
            <p class="text-muted">Belum ada pesanan terbaru.</p>
          <?php endif ?>
        </div>
      </div>
    </div>
  </div>
</main>

</body>
</html>
