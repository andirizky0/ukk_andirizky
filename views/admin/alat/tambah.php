<?php
include __DIR__ . '/../../../controllers/c_alat.php';
$c_alat = new c_alat();
$c_alat->handleAksi();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Alat</title>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(180deg, #0f2027, #203a43, #2c5364);
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }

    .card {
        background: #ffffff;
        padding: 30px;
        border-radius: 14px;
        width: 360px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.35);
        animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #2c5364;
    }

    label {
        font-weight: 600;
        font-size: 14px;
        color: #2c3e50;
    }

    input, select {
        width: 100%;
        padding: 9px 12px;
        margin-top: 5px;
        margin-bottom: 15px;
        border-radius: 8px;
        border: 1px solid #dcdcdc;
        font-size: 14px;
        transition: 0.2s;
    }

    input:focus, select:focus {
        border-color: #2c5364;
        box-shadow: 0 0 6px rgba(44,83,100,0.4);
        outline: none;
    }

    button {
        width: 100%;
        padding: 11px;
        background: linear-gradient(135deg, #0f2027, #2c5364);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(0,0,0,0.3);
    }
</style>
</head>
<body>

<div class="card">
    <h2>Tambah Data Alat</h2>
    <form method="POST">
        <label>Nama Alat</label>
        <input type="text" name="nama" required>

        <label>Stok</label>
        <input type="number" name="stok" required>

        <label>Tersedia</label>
        <input type="number" name="tersedia" required>

        <label>Kondisi</label>
        <select name="kondisi">
            <option value="baik">Baik</option>
            <option value="rusak">Rusak</option>
        </select>

        <button type="submit" name="tambah">Simpan</button>
    </form>
</div>

</body>
</html>