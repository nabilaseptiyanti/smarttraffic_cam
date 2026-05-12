<?php
require 'koneksi.php';


if(isset($_POST['register'])){

    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validasi form
    if(empty($nama) || empty($email) || empty($password)){

        $error = "Semua field wajib diisi";

    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){

        $error = "Format email tidak valid";

    } elseif(strlen($password) < 6){

        $error = "Password minimal 6 karakter";

    } else {

        // Cek email sudah ada atau belum
        $cek = mysqli_query($conn,
        "SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($cek) > 0){

            $error = "Email sudah digunakan";

        } else {

            // Enkripsi password
            $password_hash = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users(nama,email,password)
                    VALUES('$nama','$email','$password_hash')";

            if(mysqli_query($conn,$sql)){

                header("Location: login.php");
                exit;

            } else {

                $error = "Registrasi gagal";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - SmartTraffic Cam</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="container" style="max-width: 400px; margin-top: 100px;">

    <h2>Register Operator</h2>

    <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="POST">

        <input type="text"
        name="nama"
        placeholder="Nama Lengkap"
        required>

        <input type="email"
        name="email"
        placeholder="Email"
        required>

        <input type="password"
        name="password"
        placeholder="Password"
        required>

        <button type="submit"
        name="register"
        class="btn btn-primary"
        style="width:100%;">

            Register

        </button>

    </form>

    <p style="margin-top:15px;">
        Sudah punya akun?
        <a href="login.php">Login</a>
    </p>

</div>

</body>
</html>
