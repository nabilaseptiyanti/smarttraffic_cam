<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit; 
}

$uid = $_SESSION['user_id'];

// Ambil statistik untuk ditampilkan di kartu (Soal 6)
$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM monitoring WHERE user_id = $uid"))['c'];
$lancar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM monitoring WHERE user_id = $uid AND status_kemacetan = 'Lancar'"))['c'];
$padat = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM monitoring WHERE user_id = $uid AND status_kemacetan = 'Padat'"))['c'];
$macet = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM monitoring WHERE user_id = $uid AND status_kemacetan = 'Macet'"))['c'];
$latest = mysqli_query($conn, "SELECT * FROM monitoring WHERE user_id = $uid ORDER BY waktu_monitoring DESC LIMIT 5");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - SmartTraffic Cam</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <!-- 1. Tambahkan pembungkus utama ini -->
    <div class="content-wrapper">
        
        <!-- 2. Kotak putih besar untuk menampung data agar di tengah -->
        <div class="card-container">
            <h2 style="margin-top: 0;">Halo, <span style="color: var(--medium-grey);"><?= $_SESSION['nama'] ?></span>!</h2>
            <p style="color: #666;">Berikut adalah ringkasan data monitoring lalu lintas Anda.</p>
            
            <div class="card-grid">
                <div class="card" style="background: #e0e0e0;">
                    <h3>Total Data</h3>
                    <p><?= $total ?></p>
                </div>
                <div class="card" style="background: var(--lime);">
                    <h3>Lancar</h3>
                    <p><?= $lancar ?></p>
                </div>
                <div class="card" style="background: var(--mustard);">
                    <h3>Padat</h3>
                    <p><?= $padat ?></p>
                </div>
                <div class="card" style="background: #ffadad;">
                    <h3>Macet</h3>
                    <p><?= $macet ?></p>
                </div>
            </div>

            <div style="margin-top: 40px; text-align: center;">
                <a href="monitoring.php" class="btn btn-primary" style="padding: 15px 40px;">Buka Data Monitoring</a>
            </div>
        </div>

    </div> <!-- Akhir dari content-wrapper -->

    <div style="margin-top:40px;"> 
        <h3>Monitoring Terbaru</h3> 
        <table>
             <tr> <th>Lokasi CCTV</th> <th>Status</th> <th>Jumlah Kendaraan</th> </tr> 
             <?php while($d = mysqli_fetch_assoc($latest)): ?> 
                <tr> 
                    <td><?= $d['lokasi_cctv'] ?></td>
                     <td><?= $d['status_kemacetan'] ?></td>
                      <td><?= $d['jumlah_kendaraan'] ?></td> 
                    </tr> 
                    <?php endwhile; ?> 
                </table>
             </div>

    <?php include 'footer.php'; ?>
</body>
</html>