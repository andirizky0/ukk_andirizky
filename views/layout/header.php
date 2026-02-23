<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sistem Inventory</title>

<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:"Segoe UI",sans-serif;
}

body{
  background:#eef2f7;
}

/* HEADER ATAS */
.top-header{
  width:100%;
  background:linear-gradient(90deg,#1e293b,#0f172a);
  color:#fff;
  padding:14px;
  text-align:center;
  font-weight:bold;
}

/* WRAPPER */
.wrapper{
  display:flex;
  min-height:100vh;
}

/* SIDEBAR */
.sidebar{
  width:260px;
  background:linear-gradient(180deg,#0f172a,#1e293b);
  color:#e2e8f0;
}

.brand{
  text-align:center;
  padding:25px;
  border-bottom:1px solid rgba(255,255,255,0.1);
}

.brand h2{
  background:linear-gradient(90deg,#38bdf8,#6366f1);
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
}

.nav{
  list-style:none;
  padding:20px 12px;
}

.nav li a{
  display:flex;
  gap:10px;
  padding:12px 16px;
  margin-bottom:6px;
  text-decoration:none;
  color:#cbd5e1;
  border-radius:10px;
}

.nav li a:hover,
.nav li a.active{
  background:linear-gradient(90deg,#38bdf8,#6366f1);
  color:#fff;
}

/* MAIN */
.main{
  flex:1;
  padding:40px;
}

/* CONTENT */
.content{
  max-width:900px;
  margin:0 auto;
}

.page-title{
  text-align:center;
  font-size:22px;
  font-weight:bold;
  margin-bottom:25px;
  color:#1e293b;
}

/* CARD */
.card{
  background:#fff;
  padding:25px;
  border-radius:14px;
  box-shadow:0 8px 20px rgba(0,0,0,0.06);
}

/* FORM */
.form-inline{
  display:flex;
  gap:10px;
  margin-bottom:20px;
}

.form-inline input{
  flex:1;
  padding:10px 14px;
  border-radius:8px;
  border:1px solid #cbd5e1;
}

.form-inline button{
  padding:10px 18px;
  border-radius:8px;
  border:none;
  background:#22c55e;
  color:#fff;
  cursor:pointer;
}

/* TABLE */
.table{
  width:100%;
  border-collapse:collapse;
}

.table th{
  background:#6366f1;
  color:#fff;
  padding:12px;
}

.table td{
  padding:12px;
  text-align:center;
  border-bottom:1px solid #e5e7eb;
}

.table tr:hover{
  background:#f1f5f9;
}

/* ================= FOOTER ================= */
.footer {
  text-align: center;
  padding: 15px 0;
  background: #1e293b;
  color: #cbd5e1;
  font-size: 14px;
  border-top: 1px solid rgba(255,255,255,0.1);
  position: relative; /* footer mengikut alur halaman */
  width: 100%;
  margin-top: 20px;
}

/* BUTTON */
.btn{
  padding:6px 12px;
  border-radius:6px;
  font-size:12px;
  text-decoration:none;
  color:#fff;
}

.btn-edit{background:#3b82f6;}
.btn-hapus{background:#ef4444;}
</style>
</head>

<body>

<div class="top-header">
  Sistem Inventory & Peminjaman Alat
</div>

<div class="wrapper">