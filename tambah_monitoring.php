<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

require 'koneksi.php';

if (isset($_POST['submit'])) {

    $uid = $_SESSION['user_id'];

    $lokasi = $_POST['lokasi'];
    $waktu = $_POST['waktu'];
    $jumlah = (int)$_POST['jumlah'];
    $deskripsi = $_POST['deskripsi'];

    // Validasi jumlah kendaraan
    if (!is_numeric($_POST['jumlah'])) {
        die("Jumlah kendaraan harus berupa angka");
    }

    // Status otomatis
    if ($jumlah <= 20) {
        $status = 'Lancar';
    } elseif ($jumlah <= 50) {
        $status = 'Padat';
    } else {
        $status = 'Macet';
    }

    // Upload file
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    $ext = pathinfo($foto, PATHINFO_EXTENSION);

    $allowed = ['jpg', 'jpeg', 'png'];

    // Validasi format file
    if (in_array(strtolower($ext), $allowed)) {

        $newName = time() . "_" . $foto;

        move_uploaded_file($tmp, "uploads/" . $newName);

        $sql = "INSERT INTO monitoring
        (user_id, lokasi_cctv, waktu_monitoring,
        jumlah_kendaraan, status_kemacetan,
        deskripsi, foto_bukti)

        VALUES

        ('$uid', '$lokasi', '$waktu',
        '$jumlah', '$status',
        '$deskripsi', '$newName')";

        mysqli_query($conn, $sql);

        header("Location: monitoring.php");

    } else {

        echo "Format file harus JPG, JPEG, atau PNG";

    }
}
?>

<!DOCTYPE html>
<html>
<head>

    <title>Tambah Data</title>

    <link rel="stylesheet" href="assets/style.css">

</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">

    <h2>Tambah Pantauan Baru</h2>

    <form method="POST" enctype="multipart/form-data">

        <input type="text"
        name="lokasi"
        placeholder="Lokasi CCTV"
        required>

        <input type="datetime-local"
        name="waktu"
        required>

        <input type="number"
        name="jumlah"
        placeholder="Jumlah Kendaraan"
        required>

        <textarea
        name="deskripsi"
        placeholder="Deskripsi Kondisi"></textarea>

        <label>Bukti Foto (JPG/PNG):</label>

        <input type="file"
        name="foto"
        required>

        <button type="submit"
        name="submit"
        class="btn btn-primary">

            Simpan Data

        </button>

    </form>

</div>

<?php include 'footer.php'; ?>

</body>
</html>