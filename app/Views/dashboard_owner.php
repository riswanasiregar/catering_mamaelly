<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Owner</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #F0E4D3;
      min-height: 100vh;
      font-family: 'Segoe UI', sans-serif;
      color: #333;
    }
    .logo {
  display: block;
  width: 150px;
  height: auto;
  margin: 0 auto 0px; /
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
      background: linear-gradient(to right, #FFE0B2, #F78DA7);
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
      background: linear-gradient(to right, #FFE0B2, #F78DA7);
      font-weight: bold;
      border-radius: 15px 15px 0 0;
    }

    .btn-hitung {
      background: linear-gradient(135deg, #F78DA7, #FFE0B2);
      border: none;
      color: #333;
      font-weight: bold;
      border-radius: 8px;
    }

    .btn-hitung:hover {
      background: linear-gradient(135deg, #ff6e91, #ffdb9c);
      color: #222;
    }

    .stat-icon {
      font-size: 2rem;
      margin-right: 10px;
      color: #F78DA7;
    }

    #hasilPendapatan p {
      margin: 0;
      font-size: 1.1rem;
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
       .logo {
  display: block;
  width: 150px;
  height: auto;
  margin: 0 auto 0px; /
}
    }
  </style>
</head>
<body>

<div class="sidebar">
  <img src="<?= base_url('logo.png') ?>" alt="Logo" class="logo">
  <a href="<?= base_url('dashboard_owner') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="<?= base_url('pesanan_owner') ?>"><i class="bi bi-journal-text"></i> Data Pesanan</a>
  <a href="<?= base_url('pelanggan_owner') ?>"><i class="bi bi-person"></i> Pelanggan</a>
  <a href="<?= base_url('keuangan') ?>"><i class="bi bi-cash-coin"></i> Pengeluaran</a>
  <a href="<?= base_url('menu') ?>"><i class="bi bi-card-list"></i> Menu</a>
  <a href="<?= base_url('bahan_baku') ?>"><i class="bi bi-box"></i> Bahan Baku</a>
  <a href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>


<main class="content">
  <div class="dashboard-header">Dashboard Owner</div>

  <!-- Statistik -->
  <div class="row mb-4">
    <div class="col-md-3 mb-3">
      <div class="card p-3">
        <div class="d-flex align-items-center">
          <i class="bi bi-box2 stat-icon"></i>
          <div>
            <h6>Total Produk</h6>
            <h4 class="fw-bold"><?= $totalProduk ?></h4>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card p-3">
        <div class="d-flex align-items-center">
          <i class="bi bi-receipt stat-icon"></i>
          <div>
            <h6>Pesanan Hari Ini</h6>
            <h4 class="fw-bold"><?= $pesananHariIni ?></h4>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-3 mb-3">
      <div class="card p-3">
        <div class="d-flex align-items-center">
          <i class="bi bi-people stat-icon"></i>
          <div>
            <h6>Jumlah Pelanggan</h6>
            <h4 class="fw-bold"><?= $pelanggan ?></h4>
          </div>
        </div>
      </div>
    </div>


  <div class="col-md-3 mb-3">
  <div class="card p-3 shadow-sm">
    <div class="d-flex align-items-center">
      <i class="bi bi-calendar-week stat-icon me-3 fs-3 "></i>
      <div>
        <h6 class="mb-1">Pendapatan Mingguan</h6>
        <h4 class="fw-bold">Rp <?= number_format($pendapatanMingguan, 0, ',', '.') ?></h4>
      </div>
    </div>
  </div>
</div>
 </div>



  <!-- Kalkulator Pendapatan Harian -->
  <div class="card mb-4">
    <div class="card-header">Kalkulator Pendapatan Harian</div>
    <div class="card-body">
      <input type="date" id="tanggalInput" class="form-control mb-3" />
      <button onclick="hitungPendapatan()" class="btn btn-hitung">Hitung</button>

      <div id="hasilPendapatan" class="mt-4" style="display: none;">
        <p><strong>Pemasukan:</strong> <span id="pemasukan"></span></p>
        <p><strong>Pengeluaran:</strong> <span id="pengeluaran"></span></p>
        <p><strong>Pendapatan Bersih:</strong> <span id="bersih"></span></p>
      </div>
    </div>
  </div>

  <!-- Menu Terlaris -->
  <?php if ($menuTerlaris): ?>
    <div class="card mb-4">
      <div class="card-header">🔥 Menu Terlaris</div>
      <div class="card-body">
        <p class="mb-0"><?= esc($menuTerlaris->keterangan) ?> - Terjual <?= esc($menuTerlaris->total) ?>x</p>
      </div>
    </div>
  <?php endif; ?>
</main>

<script>
function hitungPendapatan() {
  const tanggal = document.getElementById('tanggalInput').value;
  if (!tanggal) {
    alert('Silakan pilih tanggal.');
    return;
  }

  fetch(`/dashboardowner/kalkulator?tanggal=${tanggal}`)
    .then(res => res.json())
    .then(data => {
      document.getElementById('pemasukan').textContent = 'Rp ' + new Intl.NumberFormat().format(data.pemasukan);
      document.getElementById('pengeluaran').textContent = 'Rp ' + new Intl.NumberFormat().format(data.pengeluaran);
      document.getElementById('bersih').textContent = 'Rp ' + new Intl.NumberFormat().format(data.pendapatan_bersih);
      document.getElementById('hasilPendapatan').style.display = 'block';
    })
    .catch(() => alert('Gagal mengambil data.'));
}
</script>

</body>
</html>
