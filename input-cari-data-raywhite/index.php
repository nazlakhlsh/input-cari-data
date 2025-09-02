<?php
session_start();
include("koneksi.php");

$username = "";
$password = "";
$err = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == '' or $password == '') {
        $err .= "<li>Silakan masukkan username dan password</li>";
    }

    if (empty($err)) {
        $sql1 = "SELECT * FROM admin WHERE username = '$username'";
        $q1 = mysqli_query($koneksi, $sql1);
        $r1 = mysqli_fetch_array($q1);

        if ($r1['password'] != md5($password)) {
            $err .= "<li>Akun tidak ditemukan</li>";
        }
    }

    if (empty($err)) {
        $login_id = $r1['login_id'];
        $sql1 = "SELECT * FROM admin_akses WHERE login_id = '$login_id'";
        $q1 = mysqli_query($koneksi, $sql1);
        $akses = array();
        while ($r1 = mysqli_fetch_array($q1)) {
            $akses[] = $r1['akses_id'];
        }

        if (empty($akses)) {
            $err .= "<li>Kamu tidak punya akses</li>";
        }
    }

    if (empty($err)) {
        // Simpan informasi login dan akses pengguna di session
        $_SESSION['username'] = $username;
        $_SESSION['akses'] = $akses;

        // Redirect ke halaman home setelah login
        header("location:home.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ray White Cinere - Database</title>
    <link href="//netdna.bootstrapcdn.com/bootstrap/3.1.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
    <style>
        /* Menyesuaikan ukuran logo dan padding header */
        .navbar-brand img {
            width: 170px; /* Ukuran logo lebih kecil */
            height: auto; /* Agar proporsional */
        }

        .navbar {
            padding: 20px 25px; /* Padding lebih kecil untuk header */
        }

        /* Menambah padding di dalam panel */
        .panel {
            padding: 20px; /* Menambah padding agar tidak mepet */
        }

        /* Memberikan padding lebih besar di input form */
        .input-group {
            padding: 0 15px; /* Menambah ruang kanan-kiri di field input */
        }

        /* Mengubah background menjadi kuning muda dan melebar hingga ke garis tepi */
        .panel-heading {
            background-color: #FFF9C4; /* Kuning muda */
            padding: 15px; /* Jarak vertikal */
            text-align: center; /* Teks berada di tengah */
            border-radius: 4px 4px 0 0; /* Melengkungkan sudut atas */
            border-bottom: 1px solid #ddd; /* Garis pemisah antara heading dan body */
            margin: -20px -20px 0 -20px; /* Melebarkan heading hingga garis tepi */
        }

        .panel-title {
            font-size: 18px;
        }

        /* Tambahan untuk mengatur panel */
        .panel-body {
            padding: 20px;
        }
    </style>
</head>

<body>
    <header>
        <nav class="navbar navbar-light" style="background-color: #FFE512;">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">
                    <img src="image/logo.png" alt="Logo" style="margin-left: 15px;">
                </a>
            </div>
        </nav>
    </header>

    <div class="container my-4">
        <div id="loginbox" style="margin-top:50px;" class="mainbox col-md-6 col-md-offset-3 col-sm-offset-2">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <div class="panel-title">Login dan Masuk ke Sistem</div>
                </div>
                <div class="panel-body">
                    <form id="loginform" class="form-horizontal" action="" method="post" role="form">
                        <div style="margin-bottom: 25px" class="input-group">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                            <input id="login-username" type="text" class="form-control" name="username" placeholder="Username">
                        </div>
                        <div style="margin-bottom: 25px" class="input-group">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                            <input id="login-password" type="password" class="form-control" name="password" placeholder="Password">
                        </div>
                        <div style="margin-top:10px" class="form-group">
                            <div class="col-sm-12 controls">
                                <input type="submit" name="login" class="btn btn-success" value="Log In" />
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
