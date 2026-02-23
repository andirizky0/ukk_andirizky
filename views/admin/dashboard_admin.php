<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Peminjaman Alat</title>

<style>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Segoe UI", sans-serif;
}

body {
  display: flex;
  flex-direction: column;
  background: #eef2f7;
}

/* ===== HEADER TAMBAHAN ===== */
.top-header {
  width: 100%;
  background: linear-gradient(90deg, #1e293b, #0f172a);
  color: white;
  padding: 12px 25px;
  text-align: center;
  font-weight: bold;
  letter-spacing: 1px;
}

/* WRAPPER BIAR SIDEBAR + MAIN TETAP SEJAJAR */
.wrapper {
  display: flex;
  flex: 1;
}

/* ===== SIDEBAR ===== */
.sidebar {
  width: 260px;
  min-height: 100vh;
  background: linear-gradient(180deg, #0f172a, #1e293b);
  color: #e2e8f0;
  box-shadow: 5px 0 25px rgba(0,0,0,0.2);
  transition: 0.3s;
}

.brand {
  text-align: center;
  padding: 25px 15px;
  border-bottom: 1px solid rgba(255,255,255,0.08);
}

.brand h2 {
  background: linear-gradient(90deg, #38bdf8, #6366f1);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}

.brand p {
  font-size: 12px;
  color: #94a3b8;
}

.nav {
  list-style: none;
  padding: 20px 10px;
}

.nav li {
  margin-bottom: 8px;
}

.nav li a {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px 18px;
  border-radius: 10px;
  text-decoration: none;
  color: #cbd5e1;
  transition: 0.3s;
}

.nav li a:hover {
  background: rgba(255,255,255,0.06);
  transform: translateX(5px);
}

.nav li a.active {
  background: linear-gradient(90deg, #38bdf8, #6366f1);
  color: white;
  font-weight: bold;
}

.logout a {
  color: #fca5a5;
}

/* ===== MAIN CONTENT ===== */
.main {
  flex: 1;
  padding: 30px;
}

.header {
  background: white;
  padding: 18px 25px;
  border-radius: 12px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.toggle-btn {
  font-size: 22px;
  cursor: pointer;
}

/* ===== CARDS ===== */
.cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 20px;
  margin-top: 30px;
}

.card {
  background: white;
  padding: 24px;
  border-radius: 14px;
  box-shadow: 0 6px 16px rgba(0,0,0,0.05);
}

.card h4 {
  color: #64748b;
  margin-bottom: 10px;
}

/* ===== TABLE ===== */
.table-box {
  margin-top: 40px;
  background: white;
  padding: 25px;
  border-radius: 14px;
  box-shadow: 0 6px 16px rgba(0,0,0,0.05);
}

table {
  width: 100%;
  border-collapse: collapse;
}

table th {
  background: #f1f5f9;
  padding: 12px;
}

table td {
  padding: 12px;
  text-align: center;
}

.status {
  padding: 5px 10px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: bold;
}

.status.pinjam { background: #fef3c7; color: #92400e; }
.status.kembali { background: #d1fae5; color: #065f46; }

/* ===== FOOTER ===== */
.footer {
  text-align: center;
  padding: 15px;
  background: #1e293b;
  color: #cbd5e1;
  font-size: 14px;
}

/* ===== RESPONSIVE ===== */
@media(max-width:768px){
  .sidebar {
    position: fixed;
    left: -260px;
    top: 0;
  }
  .sidebar.active {
    left: 0;
  }
}
</style>
</head>
<body>

<!-- HEADER TAMBAHAN -->
<div class="top-header">
  SISTEM INVENTORY & PEMINJAMAN ALAT
</div>

<div class="wrapper">
  <div class="sidebar" id="sidebar">
    <div class="brand">
      <h2>INVENTORY</h2>
      <p>Sistem Peminjaman</p>
    </div>

    <ul class="nav">
       <li><a href="/views/admin/dashboard/dashboard_admin.php">📊 Dashboard</a></li>
       
      <li><a href="/views/admin/alat/tampil_data_alat.php">📦 Data Alat</a></li>
      
      <li><a href="/views/admin/user/tampil_data.php">👤 Data User</a></li>
      
        <li><a href="/views/admin/kategori/tampil_data_kategori.php">📋 Data kategori</a></li>
        
  <li><a href="/views/admin/peminjaman/tampil_data_peminjaman.php">📋 Data Peminjaman</a></li>
  
    <li><a href="/views/admin/pengembalian/tampil_data_pengembalian.php">🔄Data pengembalian</a></li>
 
  <li><a href="/views/admin/aktivitas/tampil_log_aktivitas.php">📋 log aktivitas</a></li>
  
<li><a href="/views/index.php" class="logout"><i class="fa fa-sign-out-alt">🚪</i> Logout   </a></li>
    </ul>
  </div>

  <div class="main">
    <div class="header">
      <span class="toggle-btn" onclick="toggleSidebar()">☰</span>
      <h3>Dashboard Peminjaman Alat</h3>
      <div>Halo, Admin 👋</div>
    </div>

    <div class="cards">
      <div class="card">
        <h4>Total Alat</h4>
        <h1></h1>
      </div>
      <div class="card">
        <h4>Sedang Dipinjam</h4>
        <h1></h1>
      </div>
      <div class="card">
        <h4>Sudah Dikembalikan</h4>
        <h1></h1>
      </div>
      <div class="card">
        <h4>Menunggu Persetujuan</h4>
        <h1></h1>
      </div>
    </div>

    <div class="table-box">
      <h3>Daftar Peminjaman Terbaru</h3>
      <table>
        <tr>
          <th>No</th>
          <th>Nama Peminjam</th>
          <th>Nama Alat</th>
          <th>Tanggal Pinjam</th>
          <th>Status</th>
        </tr>
        <tr>
          <td></td><td></td><td></td><td></td><td></td>
        </tr>
        <tr>
          <td></td><td></td><td></td><td></td><td></td>
        </tr>
      </table>
    </div>
  </div>
</div>

<!-- FOOTER -->
<div class="footer">
  © 2026 Sistem Peminjaman Alat | Developed for Inventory Management
</div>

<script>
function toggleSidebar(){
  document.getElementById("sidebar").classList.toggle("active");
}
</script>

</body>
</html>