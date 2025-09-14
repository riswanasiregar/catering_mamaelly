<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Manajemen Menu - Owner</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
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
 .logo {
  display: block;
  width: 150px;
  height: auto;
  margin: 0 auto 0px; /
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

    .btn-warning {
      background-color: #ffc107;
      border: none;
      color: #000;
    }

    .btn-danger {
      background-color: #dc3545;
      border: none;
      color: white;
    }

    .input-group input.form-control {
      border-radius: 8px 0 0 8px;
    }

    .input-group .btn {
      border-radius: 0 8px 8px 0;
      background: linear-gradient(135deg, #F78DA7, #FFE0B2);
      color: #333;
      font-weight: bold;
      border: none;
    }

    .input-group .btn:hover {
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
      }
    }
  </style>
</head>
<body>

<<div class="sidebar">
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
  <div class="dashboard-header">Manajemen Menu</div>

  <?php if (session()->getFlashdata('pesan')): ?>
    <div class="alert alert-success"><?= session()->getFlashdata('pesan') ?></div>
  <?php endif; ?>
  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
  <?php endif; ?>

  <!-- Form cari -->
  <form method="get" class="mb-3">
    <div class="input-group">
      <input type="text" name="keyword" class="form-control" placeholder="Cari menu..." value="<?= esc($_GET['keyword'] ?? '') ?>">
      <button class="btn" type="submit"><i class="bi bi-search"></i> Cari</button>
    </div>
  </form>

  <!-- Form Tambah/Edit -->
  <div class="card">
    <div class="card-header"><?= isset($edit) ? 'Edit Menu' : 'Tambah Menu' ?></div>
    <div class="card-body">
      <form method="post" action="<?= base_url('menu/save') ?>">
        <input type="hidden" name="id" value="<?= isset($edit) ? $edit['id_menu'] : '' ?>">

        <div class="mb-3">
          <label for="nama_item" class="form-label">Nama Item</label>
          <input type="text" name="nama_item" id="nama_item" class="form-control" required value="<?= isset($edit) ? esc($edit['nama_item']) : '' ?>">
        </div>

        <div class="mb-3">
          <label for="deskripsi" class="form-label">Deskripsi</label>
          <textarea name="deskripsi" id="deskripsi" class="form-control" required><?= isset($edit) ? esc($edit['deskripsi']) : '' ?></textarea>
        </div>

        <div class="mb-3">
          <label for="harga" class="form-label">Harga</label>
          <input type="number" name="harga" id="harga" class="form-control" step="any" min="0" required value="<?= isset($edit) ? esc($edit['harga']) : '' ?>">
        </div>

        <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> <?= isset($edit) ? 'Update Menu' : 'Tambah Menu' ?></button>
        <?php if (isset($edit)): ?>
          <a href="<?= base_url('menu') ?>" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Batal</a>
        <?php endif; ?>
      </form>
    </div>
  </div>

  <!-- Tabel Data Menu -->
  <div class="card">
    <div class="card-header">Daftar Menu</div>
    <div class="card-body">
      <table class="table table-bordered table-hover">
        <thead class="table-light">
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1; foreach ($menu as $item): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= esc($item['nama_item']) ?></td>
              <td><?= esc($item['deskripsi']) ?></td>
              <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
              <td>
                <a href="<?= base_url('menu/edit/' . $item['id_menu']) ?>" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i> Edit</a>
                <a href="<?= base_url('menu/delete/' . $item['id_menu']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')"><i class="bi bi-trash"></i> Hapus</a>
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
