<?php
include_once __DIR__ . '/../../../controllers/c_kategori.php';

$controller = new c_kategori();
$controller->handleAksi(); // wajib sebelum HTML
$data = $controller->index();
?>

<?php
include __DIR__ . '/../../layout/header.php';
include __DIR__ . '/../../layout/sidebar.php';
?>

<!-- MAIN CONTENT -->
<div class="main">
  <div class="content">

    <div class="page-title">Data Kategori</div>

    <div class="card">

      <!-- FORM TAMBAH -->
      <form class="form-inline" method="POST">
        <input
          type="text"
          name="nama_kategori"
          placeholder="Masukkan nama kategori"
          required
        >
        <button type="submit" name="tambah">Tambah</button>
      </form>

      <!-- TABEL -->
      <table class="table">
        <tr>
          <th>No</th>
          <th>Nama Kategori</th>
          <th>Aksi</th>
        </tr>

        <?php if (!empty($data)) : ?>
          <?php $no = 1; foreach ($data as $row) : ?>
          <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($row['nama_kategori']); ?></td>
            <td>
              <a
                href="edit_kategori.php?id=<?= $row['id_kategori']; ?>"
                class="btn btn-edit"
              >
                Edit
              </a>
              <a
                href="?hapus=<?= $row['id_kategori']; ?>"
                class="btn btn-hapus"
                onclick="return confirm('Yakin hapus data ini?')"
              >
                Hapus
              </a>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php else : ?>
          <tr>
            <td colspan="3">Data kategori belum ada</td>
          </tr>
        <?php endif; ?>
      </table>

    </div>

  </div>
</div>

</div> <!-- penutup .wrapper dari header -->
</body>
</html>