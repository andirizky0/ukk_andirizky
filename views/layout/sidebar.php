<div class="sidebar" id="sidebar">
  <div class="brand">
    <h2>INVENTORY</h2>
    <p>Sistem Peminjaman</p>
  </div>

  <ul class="nav">
     <li><a href="/views/admin/dashboard/dashboard_admin.php">📊 Dashboard</a></li>
    <li>
      <a href="/views/admin/alat/tampil_data_alat.php">📦 Data Alat</a>
    </li>

    <li>
      <a href="/views/admin/user/tampil_data.php">👤 Data User</a>
    </li>
    
      <li><a href="/views/admin/kategori/tampil_data_kategori.php">🗂 kategori</a>
    </li>
    
  <li>
  <a href="/views/admin/peminjaman/tampil_data_peminjaman.php">📋 Data Peminjaman</a>
  </li>

  <li><a href="/views/admin/pengembalian/tampil_data_pengembalian.php">🔄 Data pengembalian</a>
  </li>
  
  
    <li><a href="/views/admin/aktivitas/tampil_log_aktivitas.php">📋 log aktivitas</a>
  </li>

<li><a href="/views/index.php" class="logout"><i class="fa fa-sign-out-alt">🚪</i> Logout</a></li>
    
  </ul>
</div>

<script>
function toggleSidebar(){
  document.getElementById("sidebar").classList.toggle("active");
}
</script>