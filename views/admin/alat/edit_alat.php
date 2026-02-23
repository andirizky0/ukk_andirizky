<?php
include __DIR__ . '/../../../controllers/c_alat.php';
$c_alat = new c_alat();

// Jalankan proses update kalau tombol ditekan
$c_alat->handleAksi();

// Ambil id dari URL
$id = $_GET['id'] ?? 0;

// Ambil data berdasarkan id lewat controller
$result = $c_alat->getById($id);
$data = mysqli_fetch_assoc($result);

// Kalau data tidak ditemukan
if(!$data){
    echo "Data tidak ditemukan";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Alat</title>

    <style>
 body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #1e293b, #334155);
    margin: 0;
    padding: 0;
    min-height: 100vh;
}

    .container {
        width: 420px;
        margin: 60px auto;
        background: #ffffff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        animation: fadeIn 0.5s ease-in-out;
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #333;
    }

    label {
        font-weight: 600;
        color: #555;
    }

    input[type="text"],
    input[type="number"],
    select {
        width: 100%;
        padding: 10px;
        margin-top: 6px;
        margin-bottom: 18px;
        border-radius: 8px;
        border: 1px solid #ccc;
        transition: 0.3s;
        font-size: 14px;
    }

    input:focus,
    select:focus {
        border-color: #667eea;
        outline: none;
        box-shadow: 0 0 5px rgba(102,126,234,0.5);
    }

    button {
        width: 100%;
        padding: 12px;
        background: #667eea;
        border: none;
        border-radius: 8px;
        color: white;
        font-size: 15px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
    }

    button:hover {
        background: #5a67d8;
    }

    .btn-cancel {
        display: block;
        text-align: center;
        margin-top: 12px;
        text-decoration: none;
        color: #667eea;
        font-weight: bold;
    }

    .btn-cancel:hover {
        text-decoration: underline;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    </style>
</head>

<body>

<div class="container">
    <h2>Edit Data Alat</h2>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $data['id_alat']; ?>">

        <label>Nama Alat</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama_alat']); ?>" required>

        <label>Stok</label>
        <input type="number" name="stok" value="<?= $data['stok']; ?>" required>

        <label>Tersedia</label>
        <input type="number" name="tersedia" value="<?= $data['tersedia']; ?>" required>

        <label>Kondisi</label>
        <select name="kondisi">
            <option value="baik" <?= $data['kondisi']=='baik'?'selected':''; ?>>Baik</option>
            <option value="rusak" <?= $data['kondisi']=='rusak'?'selected':''; ?>>Rusak</option>
        </select>

        <button type="submit" name="edit">Update</button>
        <a href="tampil_data_alat.php" class="btn-cancel">Batal</a>
    </form>
</div>

</body>
</html>