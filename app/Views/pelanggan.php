<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Pelanggan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #F0E4D3;
      font-family: 'Segoe UI', sans-serif;
      color: #333;
    }

    .table tbody tr:hover {
      background-color: #fdf1e9;
      cursor: pointer;
    }

    input:focus, .form-control:focus {
      border-color: #f78da7;
      box-shadow: 0 0 5px rgba(247, 141, 167, 0.5);
    }

    .logo {
      display: block;
      width: 150px;
      height: auto;
      margin: 0 auto 0px; 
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
      transition: background 0.3s ease;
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

    .btn {
      border-radius: 8px;
      transition: all 0.3s ease;
    }

    .btn-primary {
      background: linear-gradient(135deg, #F78DA7, #FFE0B2);
      border: none;
      color: #333;
      font-weight: bold;
    }

    .btn-primary:hover {
      background: linear-gradient(135deg, #ff6e91, #ffdb9c);
      color: #222;
      transform: scale(1.03);
    }

    .btn-warning:hover, .btn-danger:hover, .btn-secondary:hover {
      transform: scale(1.03);
    }

    .btn-search {
      background: linear-gradient(135deg, #F78DA7, #FFE0B2);
      color: #333;
      font-weight: bold;
      border: none;
      border-radius: 0 8px 8px 0;
    }

    .btn-search:hover {
      background: linear-gradient(135deg, #ff6e91, #ffdb9c);
      color: #222;
    }

    .input-group input.form-control {
      border-radius: 8px 0 0 8px;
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
  <div class="dashboard-header">Manajemen Pelanggan</div>

  <?php
    $sukses  = session()->getFlashdata('sukses');
    $warning = session()->getFlashdata('warning');
    $errors  = session()->getFlashdata('errors');
  ?>

  <?php if ($sukses): ?>
    <div class="alert alert-success"><?= $sukses ?></div>
  <?php endif; ?>

  <?php if ($warning): ?>
    <div class="alert alert-warning"><?= $warning ?></div>
  <?php endif; ?>


  <!-- Form Pencarian -->
  <form method="get" class="mb-3">
    <div class="input-group">
      <input type="text" name="keyword" class="form-control" placeholder="Cari pelanggan..." value="<?= esc($keyword ?? '') ?>">
      <button class="btn btn-search" type="submit"><i class="bi bi-search"></i> Cari</button>
    </div>
  </form>

 <!-- Form Tambah/Edit -->
<div class="card">
  <div class="card-header"><?= isset($edit['id_pelanggan']) ? 'Edit Pelanggan' : 'Tambah Pelanggan' ?></div>
  <div class="card-body">
    <form action="<?= base_url('pelanggan/save') ?>" method="post">
 <!-- Mengarahkan ke control -->
      <input type="hidden" name="id_pelanggan" value="<?= $edit['id_pelanggan'] ?? '' ?>">

      <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama_pelanggan" class="form-control" value="<?= $edit['nama_pelanggan'] ?? '' ?>" >
      </div>
      <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="alamat" class="form-control" value="<?= $edit['alamat'] ?? '' ?>" >
      </div>
      <div class="mb-3">
        <label>No. HP</label>
        <input type="text" name="no_hp" class="form-control" value="<?= $edit['no_hp'] ?? '' ?>" >
      </div>

      <button type="submit" class="btn btn-primary">
        <i class="bi bi-save"></i> <?= isset($edit['id_pelanggan']) ? 'Update' : 'Simpan' ?>
      </button>
      <?php if (isset($edit['id_pelanggan'])): ?>
        <a href="<?= base_url('pelanggan') ?>" class="btn btn-secondary">
          <i class="bi bi-x-circle"></i> Batal
        </a>
      <?php endif; ?>
    </form>
  </div>
</div>

  <!-- Tabel Pelanggan -->
  <div class="card">
    <div class="card-header">Daftar Pelanggan</div>
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>No. HP</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; foreach ($pelanggan as $p): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= esc($p['nama_pelanggan']) ?></td>
              <td><?= esc($p['alamat']) ?></td>
              <td><?= esc($p['no_hp']) ?></td>
              <td>
                <a href="<?= base_url('pelanggan/edit/' . $p['id_pelanggan']) ?>" class="btn btn-sm btn-warning">
                  <i class="bi bi-pencil-square"></i> Edit
                </a>
                <a href="<?= base_url('pelanggan/delete/' . $p['id_pelanggan']) ?>" onclick="return confirm('Apakah ingin menghapus data ini?')" class="btn btn-sm btn-danger">
                  <i class="bi bi-trash"></i> Hapus
                </a>
              </td>
            </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
</body>
</html>
