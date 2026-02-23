<?php
include __DIR__ . '/../../../controllers/c_alat.php';
$c_alat = new c_alat();
$c_alat->handleAksi();
$data = $c_alat->index();
?>

<?php include __DIR__ . '/../../layout/header.php'; ?>
    <?php include __DIR__ . '/../../layout/sidebar.php'; ?>
    
<style>
/* ===== CARD ===== */
.card {
  background: #fff;
  padding: 25px;
  border-radius: 14px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.05);
}

/* ===== TABLE ===== */
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 10px;
  font-size: 14px;
}

table th {
  background: #5a67d8;
  padding: 14px 10px;
  text-align: center;
  font-weight: 600;
  color: white;
}

table td {
  padding: 13px 10px;
  text-align: center;
  color: #475569l;
}

table tr:nth-child(even) {
  background: #f8fafc;
}

table tr:hover {
  background: #e0f2fe;
  transition: 0.2s;
}

/* ===== BUTTONS ===== */
.aksi-btn {
  display: flex;
  justify-content: center;
  gap: 8px;
}

.btn-edit {
  background: #3b82f6;
  color: white;
  padding: 6px 12px;
  border-radius: 6px;
  text-decoration: none;
  font-size: 13px;
  font-weight: 500;
}

.btn-edit:hover { background: #2563eb; }

.btn-hapus {
  background: #ef4444;
  color: white;
  padding: 6px 12px;
  border-radius: 6px;
  text-decoration: none;
  font-size: 13px;
  font-weight: 500;
}

.btn-hapus:hover { background: #dc2626; }

.btn-tambah {
  background: linear-gradient(90deg, #22c55e, #16a34a);
  color: white;
  padding: 9px 16px;
  border-radius: 8px;
  text-decoration: none;
  font-size: 14px;
  font-weight: 600;
}

.btn-tambah:hover { 
opacity: 0.9; 
}
</style>

    <div class="main">

        <div class="header">
            <h3>Data Alat</h3>
            <div style="display:flex; gap:18px; align-items:center;">
                <div>Total Alat: <b><?= $data['total_alat']; ?></b></div>
                <a href="tambah.php" class="btn-tambah">+ Tambah Alat</a>
            </div>
        </div>

        <div class="card">
            <table>
                <tr>
                    <th>No</th>
                    <th>Nama Alat</th>
                    <th>Stok</th>
                    <th>Tersedia</th>
                    <th>Kondisi</th>
                    <th>Aksi</th>
                </tr>

                <?php $no = 1; ?>
                <?php if(mysqli_num_rows($data['alat']) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($data['alat'])): ?>
                    <tr>
                        <td><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['nama_alat']); ?></td>
                        <td><?= $row['stok']; ?></td>
                        <td><?= $row['tersedia']; ?></td>
                        <td><?= htmlspecialchars($row['kondisi']); ?></td>
                        <td>
                            <div class="aksi-btn">
                                <a href="edit_alat.php?id=<?= $row['id_alat']; ?>" class="btn-edit">Edit</a>
                                <a href="?hapus=<?= $row['id_alat']; ?>" class="btn-hapus"
                                   onclick="return confirm('Yakin mau hapus alat ini?')">
                                   Hapus
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">Data alat kosong</td>
                    </tr>
                <?php endif; ?>
            </table>
        </div>

    </div> <!-- penutup main -->

</div> <!-- penutup wrapper -->

<?php include __DIR__ . '/../../layout/footer.php'; ?>