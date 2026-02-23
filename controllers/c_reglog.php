<?php
session_start();
include_once '../models/m_reglog.php';

$login = new m_reglog();

if (!isset($_GET['aksi'])) {
    header("Location: ../views/index.php");
    exit;
}

$aksi = $_GET['aksi'];


// ================= REGISTRASI =================
if ($aksi === 'register') {

    $nama     = $_POST['nama'];
    $email    = $_POST['email'];
    $no_tlp   = $_POST['no_tlp'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    $role     = $_POST['role'];

    $result = $login->register($nama, $email, $no_tlp, $password, $role);

    if ($result) {
        echo "<script>
                alert('Registrasi berhasil, silakan login');
                window.location='../views/index.php';
              </script>";
    } else {
        echo "<script>
                alert('Registrasi gagal');
                window.location='../views/registrasi.php';
              </script>";
    }
    exit;
}


// ================= LOGIN =================
elseif ($aksi === 'login') {

    $email    = $_POST['email'];
    $password = $_POST['password'];

    $data = $login->login($email, $password);

    if ($data) {

        // Simpan session login
        $_SESSION['id']   = $data['id'];
        $_SESSION['nama'] = $data['nama'];
        $_SESSION['role'] = $data['role'];

        // Arahkan sesuai role
if ($data['role'] === 'Admin') {
    header("Location: ../views/admin/dashboard_admin.php");
    exit;
} elseif ($data['role'] === 'Petugas') {
    header("Location: ../views/petugas/dashboard_petugas.php");
    exit;
} elseif ($data['role'] === 'Peminjam') {
    header("Location: ../views/peminjam/dashboard_peminjam.php");
    exit;
}

    } else {
        echo "<script>
                alert('Email atau password salah');
                window.location='../views/index.php';
              </script>";
    }
    exit;
}
?>