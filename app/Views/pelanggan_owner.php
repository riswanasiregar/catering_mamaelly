<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Data Pelanggan - Owner</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      background-color: #F0E4D3;
      font-family: 'Segoe UI', sans-serif;
      color: #333;
    }

    input:focus, .btn-cari:focus {
      outline: none !important;
      box-shadow: none !important;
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
      margin-left: 250px;
      padding: 30px;
    }

    .dashboard-header {
      background: linear-gradient(to right, #FFE0B2, #F78DA7);
      color: #333;
      padding: 15px 20px;
      border-radius: 12px;
      margin-bottom: 30px;
      font-weight: bold;
      font-size: 1.6rem;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .card {
      background-color: #fff;
      border-radius: 12px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      margin-bottom: 30px;
    }

    .card-header {
      background: linear-gradient(to right, #FFE0B2, #F78DA7);
      color: #333;
      font-weight: bold;
      padding: 15px;
      border-radius: 12px 12px 0 0;
    }

    .input-group .form-control {
      border-radius: 8px 0 0 8px;
    }

    .btn-cari {
      background: linear-gradient(135deg, #F78DA7, #FFE0B2);
      color: #333;
      font-weight: bold;
      border: none;
      border-radius: 0 8px 8px 0;
    }

    .btn-cari:hover {
      background: linear-gradient(135deg, #ff6e91, #ffdb9c);
      color: #222;
    }

    @media (max-width: 768px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
      }

      .content {
        margin-left: 0;
        padding: 20px;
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
  <div class="dashboard-header">Data Pelanggan</div>

  <!-- Form Cari -->
  <form method="get" class="mb-4">
    <div class="input-group">
      <input type="text" name="keyword" class="form-control" placeholder="Cari pelanggan..." value="<?= esc($_GET['keyword'] ?? '') ?>">
      <button class="btn btn-cari" type="submit">
        <i class="bi bi-search"></i> Cari
      </button>
    </div>
  </form>

  <div class="card">
    <div class="card-header">Tabel Pelanggan</div>
    <div class="card-body">
      <table class="table table-bordered table-hover">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Nomor HP</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; foreach ($pelanggan as $row): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= esc($row['nama_pelanggan']) ?></td>
              <td><?= esc($row['alamat']) ?></td>
              <td><?= esc($row['no_hp']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>

</body>
</html>
