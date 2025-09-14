<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Pesanan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {
      background-color: #F0E4D3;
      font-family: 'Segoe UI', sans-serif;
      color: #333;
    }

    .sidebar {
      position: fixed;
      top: 0; left: 0;
      width: 250px; height: 100vh;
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
      padding: 15px 20px;
      font-size: 1.6rem;
      font-weight: bold;
      border-radius: 12px;
      margin-bottom: 30px;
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
.logo {
  display: block;
  width: 150px;
  height: auto;
  margin: 0 auto 0px; /
}
    .form-control:focus {
      border-color: #999 !important;
      box-shadow: none !important;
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

<div class="sidebar">
  <img src="<?= base_url('logo.png') ?>" alt="Logo" class="logo">
  <a href="<?= base_url('dashboard_admin') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
  <a href="<?= base_url('pesanan') ?>"><i class="bi bi-journal-text"></i> Pesanan</a>
  <a href="<?= base_url('pelanggan') ?>"><i class="bi bi-person"></i> Pelanggan</a>
  <a href="<?= base_url('menuKasir') ?>"><i class="bi bi-card-list"></i> Menu</a>
  <a href="<?= base_url('logout') ?>"><i class="bi bi-box-arrow-right"></i> Logout</a>
</div>

<main class="content">
  <div class="dashboard-header">Manajemen Pesanan</div>

  <?php if (session()->getFlashdata('sukses')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('sukses') ?></div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
  <?php endif; ?>

  <!-- Form Pencarian -->
  <form method="get" class="mb-3">
    <div class="input-group">
      <input type="text" name="cari" class="form-control" placeholder="Cari nama/menu..." value="<?= esc($_GET['cari'] ?? '') ?>">
      <button class="btn btn-search" type="submit"><i class="bi bi-search"></i> Cari</button>
    </div>
  </form>

 <?php $formData = $editData ?? []; ?>

<!-- Form Tambah/Edit Pesanan -->
<div class="card">
  <div class="card-header"><?= isset($formData['id_pesanan']) ? 'Edit Pesanan' : 'Tambah Pesanan' ?></div>
  <div class="card-body">
    <form method="post" action="<?= isset($formData['id_pesanan']) ? base_url('pesanan/update/' . $formData['id_pesanan']) : base_url('pesanan/simpan') ?>">
      <input type="hidden" name="id_pesanan" value="<?= esc($formData['id_pesanan'] ?? '') ?>">

      <div class="row">
        <div class="col-md-6 mb-3">
          <label>Nama Pelanggan</label>
          <input type="text" name="nama_pelanggan" class="form-control" value="<?= esc($formData['nama_pelanggan'] ?? '') ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label>Alamat</label>
          <input type="text" name="alamat" class="form-control" value="<?= esc($formData['alamat'] ?? '') ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label>No. HP</label>
          <input type="text" name="no_hp" class="form-control" value="<?= esc($formData['no_hp'] ?? '') ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label>Menu</label>
          <select name="keterangan" id="menu" class="form-control" required>
            <option value="">-- Pilih Menu --</option>
            <?php foreach ($menu as $m): ?>
              <option value="<?= esc($m['nama_item']) ?>" data-harga="<?= esc($m['harga']) ?>" <?= ($formData['keterangan'] ?? '') === $m['nama_item'] ? 'selected' : '' ?>>
                <?= esc($m['nama_item']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-6 mb-3">
          <label>Harga Item</label>
          <input type="number" id="harga_item" name="harga_item" class="form-control" value="<?= esc($formData['harga_item'] ?? '') ?>" readonly>
        </div>
        <div class="col-md-6 mb-3">
          <label>Jumlah</label>
          <input type="number" id="jumlah" name="jumlah" class="form-control" value="<?= esc($formData['jumlah'] ?? '') ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label>Total Bayar</label>
          <input type="number" id="jumlah_bayar" name="jumlah_bayar" class="form-control" value="<?= esc($formData['jumlah_bayar'] ?? '') ?>" readonly>
        </div>
        <div class="col-md-6 mb-3">
          <label>Tanggal Pengambilan</label>
          <input type="date" name="tanggal_pengambilan" class="form-control" value="<?= esc($formData['tanggal_pengambilan'] ?? '') ?>" required>
        </div>
        <div class="col-md-6 mb-3">
          <label>Metode Pembayaran</label>
          <select name="metode_bayar" class="form-control" required>
            <option value="Transfer" <?= ($formData['metode_bayar'] ?? '') === 'Transfer' ? 'selected' : '' ?>>Transfer</option>
            <option value="Tunai" <?= ($formData['metode_bayar'] ?? '') === 'Tunai' ? 'selected' : '' ?>>Tunai</option>
          </select>
        </div>
      </div>

      <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
      <?php if (isset($formData['id_pesanan'])): ?>
        <a href="<?= base_url('pesanan') ?>" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Batal</a>
      <?php endif; ?>
    </form>
  </div>
</div>

<!-- Tabel Pesanan -->
<div class="card mt-4">
  <div class="card-header">Daftar Pesanan</div>
  <div class="card-body table-responsive">
    <table class="table table-bordered table-hover">
      <thead class="table-warning">
        <tr>
          <th>#</th>
          <th>Nama</th>
          <th>Menu</th>
          <th>Jumlah</th>
          <th>Tanggal</th>
          <th>Total</th>
          <th>Dibayar</th>
          <th>Sisa</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; foreach ($pesanan as $p): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= esc($p['nama_pelanggan']) ?></td>
            <td><?= esc($p['keterangan']) ?></td>
            <td><?= esc($p['jumlah']) ?></td>
            <td><?= esc($p['tanggal_pengambilan']) ?></td>
            <td>Rp<?= number_format($p['total_biaya'], 0, ',', '.') ?></td>
            <td>Rp<?= number_format($p['jumlah_bayar'], 0, ',', '.') ?></td>
            <td>Rp<?= number_format($p['sisa_bayar'], 0, ',', '.') ?></td>
            <td><?= esc($p['status']) ?></td>
            <td>
              <a href="<?= base_url('pesanan/edit/' . $p['id_pesanan']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i></a>
              <a href="<?= base_url('pesanan/delete/' . $p['id_pesanan']) ?>" onclick="return confirm('Yakin hapus?')" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a>
            </td>
          </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const menu = document.getElementById('menu');
  const hargaItem = document.getElementById('harga_item');
  const jumlah = document.getElementById('jumlah');
  const jumlahBayar = document.getElementById('jumlah_bayar');

  function updateHarga() {
    const harga = parseInt(menu.options[menu.selectedIndex]?.dataset.harga || 0);
    hargaItem.value = harga;
    updateTotal();
  }

  function updateTotal() {
    const total = (parseInt(hargaItem.value) || 0) * (parseInt(jumlah.value) || 0);
    jumlahBayar.value = total;
  }

  menu.addEventListener('change', updateHarga);
  jumlah.addEventListener('input', updateTotal);
  updateHarga();
});
</script>