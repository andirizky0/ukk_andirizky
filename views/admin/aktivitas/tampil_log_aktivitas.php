<?php
// include koneksi dan controller
include_once __DIR__ . '/../../../models/m_koneksi.php';
include_once __DIR__ . '/../../../controllers/c_log_aktivitas.php';

// buat object koneksi
$con = new m_koneksi(); 

// buat object controller
$log = new c_log_aktivitas($con);

// ambil semua log
$data_log = $log->index();
?>

<?php include __DIR__ . '/../../layout/header.php'; ?>
<?php include __DIR__ . '/../../layout/sidebar.php'; ?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Log Aktivitas</title>

    <style>
        /* RESET */
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: "Segoe UI", Arial, sans-serif;
        }

        body{
            background:#f0f2f5;
        }

        /* AREA KONTEN (BIAR GA KETIMPA SIDEBAR) */
        .content{
            margin-left:260px; /* sesuaikan lebar sidebar */
            padding:30px;
        }

        h2{
            margin-bottom:20px;
            color:#333;
            font-weight:600;
        }

        /* CARD */
        .card{
            background:#fff;
            padding:20px;
            border-radius:10px;
            box-shadow:0 4px 12px rgba(0,0,0,0.08);
        }

        /* TABEL */
        table{
            width:100%;
            border-collapse:collapse;
        }

        thead{
            background:#0d6efd;
        }

        th{
            color:#fff;
            text-align:left;
            padding:12px 15px;
            font-size:14px;
        }

        td{
            padding:12px 15px;
            border-bottom:1px solid #eee;
            font-size:14px;
            color:#333;
        }

        tr:hover{
            background:#f8f9fa;
        }

        .no-data{
            text-align:center;
            padding:20px;
            color:#888;
            font-style:italic;
        }

        /* RESPONSIVE */
        @media(max-width:768px){
            .content{
                margin-left:0;
                padding:20px;
            }

            table{
                font-size:13px;
            }
        }
    </style>
</head>
<body>

<div class="content">
    <h2>Log Aktivitas Peminjaman Alat</h2>

    <div class="card">
        <table>
            <thead>
                <tr>
                    <th>ID Log</th>
                    <th>ID User</th>
                    <th>Aktivitas</th>
                    <th>Tanggal Aktivitas</th>
                </tr>
            </thead>
            <tbody>
                <?php if($data_log && mysqli_num_rows($data_log) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($data_log)): ?>
                        <tr>
                            <td><?= $row['id_log']; ?></td>
                            <td><?= $row['id_user']; ?></td>
                            <td><?= $row['aktivitas']; ?></td>
                            <td><?= $row['tanggal_aktivitas']; ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="no-data">Belum ada log aktivitas.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../../layout/footer.php'; ?>
</body>
</html>