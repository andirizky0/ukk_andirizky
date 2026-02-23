<?php
include_once __DIR__ . '/../../../controllers/c_user.php';
$controller = new c_user();
$data = $controller->index();
?>

<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php include __DIR__ . '/../../layout/sidebar.php'; ?>
<style>
/* ===== CARD UMUM ===== */
.card{
  background:white;
  padding:20px;
  border-radius:12px;
  box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* ===== TABLE GLOBAL ===== */
table{
  width:100%;
  border-collapse:collapse;
  margin-top:15px;
  font-size:14px;
}

th, td{
  padding:10px;
  text-align:center;
}

th{
  background:#5a67d8;
  color:white;
  font-size:13px;
  text-transform:uppercase;
}

tr:nth-child(even){
  background:#f1f5ff;
}

tr:hover{
  background:#e0e7ff;
}

/* ===== TOMBOL AKSI ===== */
.edit{
  background:#3b82f6;
  color:white;
  padding:6px 12px;
  border-radius:5px;
  font-size:12px;
  font-weight:bold;
  text-decoration:none;
}

.edit:hover{
  background:#2563eb;
}

.hapus{
  background:#ef4444;
  color:white;
  padding:6px 12px;
  border-radius:5px;
  font-size:12px;
  font-weight:bold;
  text-decoration:none;
}

.hapus:hover{
  background:#dc2626;
}
</style>
<div class="main">
    <h2>Data User</h2>

    <div class="card">
        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No Telp</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            while($row = mysqli_fetch_assoc($data)){
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $row['nama'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['no_tlp'] ?></td>
                <td><?= $row['role'] ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id_user'] ?>" class="edit">Edit</a>
                    <a href="/controllers/c_user.php?aksi=hapus&id=<?= $row['id_user'] ?>"
                       class="hapus"
                       onclick="return confirm('Yakin ingin menghapus user ini?')">
                       Hapus
                    </a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>