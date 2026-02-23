<?php
include_once __DIR__ . '/../../../controllers/c_kategori.php';

$controller = new c_kategori();
$controller->handleAksi();

if (!isset($_GET['id'])) die("ID tidak ditemukan");

$data = $controller->getById($_GET['id']);
if (!$data) die("Data tidak ditemukan");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            color: #2f3e4e;
            margin-top: 60px;
        }

        form {
            width: 400px;
            margin: 30px auto;
            background: #ffffff;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border-top: 5px solid #0d6efd; /* biru */
        }

        input[type="text"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            outline: none;
            transition: 0.3s;
        }

        input[type="text"]:focus {
            border-color: #0d6efd;
        }

        /* TOMBOL UPDATE */
        button {
            background-color: #0d6efd; /* biru */
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #0b5ed7;
        }

        /* TOMBOL KEMBALI */
        a {
            margin-left: 10px;
            text-decoration: none;
            background-color: #0d6efd; /* biru */
            color: #fff;
            padding: 10px 18px;
            border-radius: 5px;
            transition: 0.3s;
        }

        a:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>

<body> 

<h2>Edit Kategori</h2>

<form method="POST">
    <input type="hidden" name="id_kategori" value="<?= $data['id_kategori']; ?>">

    <input type="text" name="nama_kategori"
           value="<?= $data['nama_kategori']; ?>" required>

    <br><br>

    <button type="submit" name="update">Update</button>
    <a href="tampil_data_kategori.php">Kembali</a>
</form>

</body>
</html>