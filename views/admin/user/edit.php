<?php
include_once __DIR__ . '/../../../controllers/c_peminjaman.php';
$c_peminjaman = new c_peminjaman();

// validasi id
if (!isset($_GET['id'])) {
    die("ID peminjaman tidak ditemukan!");
}

$id = $_GET['id'];

// ambil data peminjaman berdasarkan ID
try {
    $data = $c_peminjaman->getById($id);
} catch (Exception $e) {
    die($e->getMessage());
}

// proses update jika form disubmit
if (isset($_POST['update'])) {
    try {
        $c_peminjaman->edit($id, $_POST);
        echo "<script>alert('Data berhasil diupdate!'); window.location='peminjaman.php';</script>";
        exit;
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php include __DIR__ . '/../../layout/sidebar.php'; ?>

<div class="main-content">
  <div class="content-wrapper">
    <h2>Edit Peminjaman</h2>

    <?php if (!empty($error)) : ?>
        <div style="color:red; margin-bottom:15px;">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST">
      <div>
        <label>Nama Peminjam</label><br>
        <input type="text" name="id_user" value="<?= htmlspecialchars($data['id_user']); ?>" required>
      </div>
      <div>
        <label>Nama Alat</label><br>
        <input type="text" name="id_alat" value="<?= htmlspecialchars($data['id_alat']); ?>" required>
      </div>
      <div>
        <label>Tanggal Pinjam</label><br>
        <input type="date" name="tanggal_pinjam" value="<?= htmlspecialchars($data['tanggal_pinjam']); ?>" required>
      </div>
      <div>
        <label>Jumlah</label><br>
        <input type="number" name="jumlah" value="<?= htmlspecialchars($data['jumlah']); ?>" required>
      </div>
      <div>
        <label>Keterangan</label><br>
        <textarea name="keterangan"><?= htmlspecialchars($data['keterangan']); ?></textarea>
      </div>
      <div style="margin-top:10px;">
        <button type="submit" name="update" style="padding:8px 12px; background:#4e73df; color:white; border:none; border-radius:4px;">Update</button>
        <a href="peminjaman.php" style="padding:8px 12px; background:#6c757d; color:white; border-radius:4px; text-decoration:none;">Batal</a>
      </div>
    </form>
  </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>