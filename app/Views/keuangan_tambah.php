<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Tambah Data Keuangan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #F0E4D3;
      font-family: 'Segoe UI', sans-serif;
      color: #333;
    }

    input:focus, button:focus, .btn:focus {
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
      font-size: 1.3rem;
    }

    .form-label i {
      margin-right: 6px;
      color: #F78DA7;
    }

    .form-control {
      border-radius: 8px;
    }

    .btn-success {
      background: #F78DA7;
      border: none;
      font-weight: bold;
      font-size: 1rem;
    }

    .btn-success:hover {
      background: #f46b8b;
    }

    .btn-secondary {
      font-size: 1rem;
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

<!-- Sidebar -->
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
  <div class="card">
    <div class="card-header">
      <i class="bi bi-journal-plus"></i> Tambah Data Keuangan
    </div>
    <div class="card-body">
      <?php if (session('errors')): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach (session('errors') as $error): ?>
              <li><?= esc($error) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form action="/keuangan/store" method="post">
        <div class="mb-3">
          <label for="tanggal" class="form-label">
            <i class="bi bi-calendar-event"></i> Tanggal
          </label>
          <input type="date" name="tanggal" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="jumlah" class="form-label">
            <i class="bi bi-currency-dollar"></i> Jumlah
          </label>
          <input type="number" name="jumlah" class="form-control" required>
        </div>

        <div class="mb-4">
          <label for="kategori" class="form-label">
            <i class="bi bi-tags"></i> Kategori
          </label>
          <select name="kategori" class="form-control" required>
            <option value="">-- Pilih Kategori --</option>
            <option value="Operasional">Operasional</option>
            <option value="Bahan Baku">Bahan Baku</option>
            <option value="Gaji Karyawan">Gaji Karyawan</option>
            <option value="Lainnya">Lainnya</option>
          </select>
        </div>

        <button class="btn btn-success w-100 mb-2">
          <i class="bi bi-check-circle"></i> Simpan
        </button>
        <a href="/keuangan" class="btn btn-secondary w-100">
          <i class="bi bi-arrow-left-circle"></i> Kembali
        </a>
      </form>
    </div>
  </div>
</main>

</body>
</html>
