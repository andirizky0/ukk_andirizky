<?php
include_once __DIR__ . '/../../../controllers/c_peminjaman.php';
$c_peminjaman = new c_peminjaman();

// hapus data
if (isset($_GET['hapus'])) {
    $c_peminjaman->hapus($_GET['hapus']);
    echo "<script>window.location='peminjaman.php';</script>";
}

$data = $c_peminjaman->index();
?>

<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php include __DIR__ . '/../../layout/sidebar.php'; ?>

<style>
/* ===== AREA KONTEN ===== */
.main-content{
  padding:20px;
}

.content-wrapper{
  background:#ffffff;
  padding:20px;
  border-radius:10px;
  box-shadow:0 4px 12px rgba(0,0,0,.08);
}

/* ===== JUDUL ===== */
.content-wrapper h2{
  margin-bottom:15px;
  color:#2d3748;
}

/* ===== TOMBOL TAMBAH ===== */
.btn-tambah{
  display:inline-block;
  margin-bottom:15px;
  padding:10px 16px;
  background:#1cc88a;
  color:white;
  border-radius:6px;
  text-decoration:none;
  font-size:14px;
}

.btn-tambah:hover{
  background:#17a673;
}

/* ===== TABEL ===== */
.table-peminjaman{
  width:100%;
  border-collapse:collapse;
  font-size:13px;
}

.table-peminjaman th{
  background:#5a67d8;
  color:white;
  padding:10px;
  text-transform:uppercase;
}

.table-peminjaman td{
  padding:10px;
  text-align:center;
  border-bottom:1px solid #e2e8f0;
}

.table-peminjaman tr:nth-child(even){
  background:#f7f9ff;
}

.table-peminjaman tr:hover{
  background:#edf2ff;
}

/* ===== AKSI ===== */
.edit{
  background:#4e73df;
  color:white;
  padding:6px 10px;
  border-radius:4px;
  text-decoration:none;
  font-size:12px;
}

.edit:hover{
  background:#2e59d9;
}

.hapus{
  background:#e74a3b;
  color:white;
  padding:6px 10px;
  border-radius:4px;
  text-decoration:none;
  font-size:12px;
}

.hapus:hover{
  background:#c0392b;
}
</style>

<div class="main-content">
  <div class="content-wrapper">

    <h2>Data Peminjaman</h2>

    <a href="tambah.php" class="btn-tambah">+ Tambah Peminjaman</a>

    <table class="table-peminjaman">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nama Peminjam</th>
          <th>Nama Alat</th>
          <th>Tanggal Pinjam</th>
          <th>Tanggal Kembali</th>
          <th>Jumlah</th>
          <th>Status</th>
          <th>Keterangan</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($data)) : ?>
          <?php foreach ($data as $row) : ?>
          <tr>
            <td><?= $row['id_peminjaman']; ?></td>
            <td><?= $row['nama_peminjam']; ?></td>
            <td><?= $row['nama_alat']; ?></td>
            <td><?= $row['tanggal_pinjam']; ?></td>
            <td><?= $row['tanggal_kembali'] ?: '-'; ?></td>
            <td><?= $row['jumlah']; ?></td>
            <td><?= $row['status']; ?></td>
            <td><?= $row['keterangan']; ?></td>
            <td>
              <a href="/views/admin/peminjaman/edit.php?id=<?= $row['id_peminjaman']; ?>" class="edit">Edit</a>
              <a href="?hapus=<?= $row['id_peminjaman']; ?>" 
                 class="hapus"
                 onclick="return confirm('Yakin mau dihapus?')">Hapus</a>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php else : ?>
          <tr>
            <td colspan="9">Tidak ada data peminjaman</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>

  </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>