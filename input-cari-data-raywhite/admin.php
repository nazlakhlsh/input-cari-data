<?php
session_start();

// Cek apakah session 'akses' ada dan berisi array
if (!isset($_SESSION['akses']) || !is_array($_SESSION['akses'])) {
    // Jika tidak ada session akses atau bukan array, redirect ke home
    header("location:home.php");
    exit();
}

// Cek apakah pengguna punya akses admin
if (!in_array('admin', $_SESSION['akses'])) {
    // Jika tidak punya akses admin, redirect ke home
    header("location:home.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ray White Cinere - Database</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        .navbar-brand img {
            width: 170px;
            height: auto;
        }

        .navbar {
            padding: 20px 25px;
        }

        .panel {
            padding: 20px;
        }

        .input-group {
            padding: 0 15px;
        }

        .panel-heading {
            padding: 15px;
            text-align: center;
            border-radius: 4px 4px 0 0;
            border-bottom: 1px solid #ddd;
            margin: -20px -20px 0 -20px;
        }

        .panel-title {
            font-size: 18px;
        }

        .panel-body {
            padding: 20px;
        }

        .panel-title {
            font-size: 24px;
            font-weight: bold;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
        }

        .navbar-nav {
            margin-left: 20px;
            display: flex;
            align-items: center;
        }

        .nav-item {
            margin-left: 15px;
        }

        .nav-link {
            color: black !important;
        }

        h2 {
            margin-top: 15px;
        }

        .jumbotron {
            padding: 2rem 1rem;
            background-color: #FFF4B5;
            border-radius: 0.3rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        footer {
            background-color: #595959;
            color: white;
            text-align: center;
            padding: 15px 0;
            position: relative;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-lg" style="background-color: #FFE512;">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">
                    <img src="image/logo.png" alt="Logo" style="margin-left: 15px;">
                </a>
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 flex-row">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="home.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="admin.php">Admin Page</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="user.php">Search Page</a>
                    </li>
                </ul>
                <a class="nav-link" href="logout.php">Log Out >>></a>
            </div>
        </nav>
    </header>

    <main class="container">
        <h2> Admin Page </h2>
        <p> On this admin page, the admin can input property data, update the data, and also delete existing property data. </p>

        <p class="mb-4">To add data, you can click the button below.</p>
        <p class="mb-4">
            <a href="input.php">
                <input type="button" class="btn btn-primary" value="Input Data" />
            </a>
        </p>

        <div class="row">
            <div class="col-md-6">
                <div class="jumbotron">
                    <h3><a href="admin-depok.php" style="color: black;">Depok</a></h3>
                    <p>Click here to view Depok property data.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="jumbotron">
                    <h3><a href="admin-jaksel.php" style="color: black;">Jakarta Selatan</a></h3>
                    <p>Click here to view Jakarta Selatan property data.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="jumbotron">
                    <h3><a href="admin-jakbar.php" style="color: black;">Jakarta Barat</a></h3>
                    <p>Click here to view Jakarta Barat property data.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="jumbotron">
                    <h3><a href="admin-jaktim.php" style="color: black;">Jakarta Timur</a></h3>
                    <p>Click here to view Jakarta Timur property data.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="jumbotron">
                    <h3><a href="admin-jakut.php" style="color: black;">Jakarta Utara</a></h3>
                    <p>Click here to view Jakarta Utara property data.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="jumbotron">
                    <h3><a href="admin-jakpus.php" style="color: black;">Jakarta Pusat</a></h3>
                    <p>Click here to view Jakarta Pusat property data.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="jumbotron">
                    <h3><a href="admin-tangsel.php" style="color: black;">Tangerang Selatan</a></h3>
                    <p>Click here to view Tangerang Selatan property data.</p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="jumbotron">
                    <h3><a href="admin-daerah.php" style="color: black;">Daerah</a></h3>
                    <p>Click here to view other property data from different regions.</p>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div>© 2024 Ray White Cinere</div>
    </footer>
</body>

</html>
