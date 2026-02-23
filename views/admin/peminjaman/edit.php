<?php
include_once __DIR__ . '/../../../controllers/c_peminjaman.php';
$c_peminjaman = new c_peminjaman();

// validasi id
if (!isset($_GET['id'])) {
    die('ID tidak ditemukan');
}

$id = $_GET['id'];
$data = $c_peminjaman->getById($id);

// proses update
if (isset($_POST['update'])) {
    $c_peminjaman->edit($id, $_POST);
    echo "<script>
        alert('Data berhasil diupdate');
        window.location='../peminjaman/tampil_data_peminjaman.php';
    </script>";
}
?>

<style>
.form-box{
  max-width:500px;
  background:#fff;
  padding:20px;
  margin:20px auto;
  border-radius:10px;
  box-shadow:0 4px 12px rgba(0,0,0,.08);
}

label{
  display:block;
  margin-top:10px;
}

input, textarea, select{
  width:100%;
  padding:8px;
  margin-top:5px;
}

.btn{
  margin-top:15px;
  padding:10px 15px;
  border:none;
  border-radius:6px;
  cursor:pointer;
}

.btn-update{
  background:#4e73df;
  color:#fff;
}

.btn-back{
  background:#6c757d;
  color:#fff;
  text-decoration:none;
  padding:10px 15px;
  border-radius:6px;
  display:inline-block;
  margin-top:10px;
}
</style>

<div class="main-content">
  <div class="form-box">
    <h2>Edit Peminjaman</h2>

    <!-- ✅ FORM DIBUKA DI SINI -->
    <form method="post">

      <label>Nama Peminjam</label>
      <input type="text" name="nama_peminjam"
             value="<?= $data['nama_peminjam']; ?>" required>

      <label>Nama Alat</label>
      <input type="text" name="nama_alat"
             value="<?= $data['nama_alat']; ?>" required>

      <label>Tanggal Pinjam</label>
      <input type="date" name="tanggal_pinjam"
             value="<?= $data['tanggal_pinjam']; ?>" required>

      <label>Tanggal Kembali</label>
      <input type="date" name="tanggal_kembali"
             value="<?= $data['tanggal_kembali']; ?>">

      <label>Jumlah</label>
      <input type="number" name="jumlah"
             value="<?= $data['jumlah']; ?>" required>

      <label>Status</label>
      <select name="status" required>
        <option value="dipinjam" <?= $data['status']=='dipinjam'?'selected':''; ?>>
          Dipinjam
        </option>
        <option value="dikembalikan" <?= $data['status']=='dikembalikan'?'selected':''; ?>>
          Dikembalikan
        </option>
      </select>

      <label>Keterangan</label>
      <textarea name="keterangan"><?= $data['keterangan']; ?></textarea>

      <!-- ✅ TOMBOL UPDATE DI DALAM FORM -->
      <button type="submit" name="update" class="btn btn-update">
        Update
      </button>

      <a href="../peminjaman/peminjaman.php" class="btn-back">
        Kembali
      </a>

    </form>
    <!-- ✅ FORM DITUTUP DI SINI -->

  </div>
</div>