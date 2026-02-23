<?php  
require_once __DIR__ . '/../../../controllers/c_pengembalian.php';  
  
$controller = new c_pengembalian();  
$controller->handleAksi();  
$data = $controller->index();  
?>  

<?php include __DIR__ . '/../../layout/header.php'; ?>  
<?php include __DIR__ . '/../../layout/sidebar.php'; ?>  

<style>
/* CARD */
.card {
  background: #ffffff;
  border-radius: 10px;
  padding: 16px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  overflow-x: auto;
}

/* TABLE */
.table {
  width: 100%;
  border-collapse: collapse;
  font-size: 14px;
}

/* HEADER */
.table th {
  background: #2563eb;
  color: #ffffff;
  padding: 12px;
  text-align: center;
  border: 1px solid #e5e7eb;
  white-space: nowrap;
}

/* BODY */
.table td {
  padding: 10px;
  border: 1px solid #e5e7eb;
  text-align: center;
  white-space: nowrap;
}

/* ZEBRA */
.table tr:nth-child(even) {
  background: #f9fafb;
}

/* HOVER */
.table tr:hover {
  background: #eef2ff;
}

/* BUTTON */
.btn {
  padding: 6px 12px;
  border-radius: 6px;
  text-decoration: none;
  font-size: 13px;
  display: inline-block;
}

/* HAPUS */
.btn-hapus {
  background: #ef4444;
  color: white;
}

.btn-hapus:hover {
  background: #dc2626;
}

/* RESPONSIVE */
@media (max-width: 768px) {
  .table {
    font-size: 12px;
  }

  .table th,
  .table td {
    padding: 8px;
  }
}
</style>

<!-- MAIN CONTENT -->
<div class="main">  
  <div class="content">  

    <div class="page-title">Data Pengembalian</div>  

    <div class="card">  

      <table class="table">  
        <tr>  
          <th>No</th>  
          <th>ID Peminjaman</th>  
          <th>Tanggal Kembali</th>  
          <th>Kondisi</th>  
          <th>Denda</th>  
          <th>Aksi</th>  
        </tr>  

        <?php if (!empty($data)) : ?>  
          <?php $no = 1; foreach ($data as $row) : ?>  
          <tr>  
            <td><?= $no++; ?></td>  
            <td><?= $row['id_peminjaman']; ?></td>  
            <td><?= $row['tanggal_dikembalikan']; ?></td>  
            <td><?= $row['kondisi_kembali']; ?></td>  
            <td><?= $row['denda']; ?></td>  
            <td>  
              <a  
                href="?hapus=<?= $row['id_pengembalian']; ?>"  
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
            <td colspan="6" style="text-align:center;">  
              Data pengembalian belum ada  
            </td>  
          </tr>  
        <?php endif; ?>  

      </table>  

    </div>

  </div>  
</div>  

<?php include __DIR__ . '/../../layout/footer.php'; ?>  

</div>  
</body>  
</html>