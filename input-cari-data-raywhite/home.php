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

        .jumbotron {
            padding: 4rem 2rem;
            margin: 3rem auto;
            background-color: #FFF4B5;
            border-radius: 0.3rem;
            width: 80%;
        }

        main {
            display: flex;
            justify-content: center;
        }

        h2 {
            color: black;
        }

        .jumbotron p {
            font-size: 1.25rem;
        }

        footer {
            background-color: #595959;
            color: white;
            text-align: center;
            padding: 15px 0;
            position: fixed;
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

    <main>
        <div class="jumbotron">
            <h2>Selamat Datang di Aplikasi Database RayWhite Cinere</h2>

            <p>Di sini, tim pemasaran dapat dengan mudah mengakses dan mengelola
                data properti secara efisien, mencegah terjadinya penayangan ganda.
                Dengan akses terkini ke informasi properti, kami memastikan setiap listing
                tersaji dengan jelas dan akurat. Mari tingkatkan kolaborasi internal dan
                efisiensi operasional dengan memanfaatkan sumber daya ini untuk keberhasilan bersama!
            </p>
        </div>
    </main>

    <footer>
        <div>© 2024 Ray White Cinere</div>
    </footer>
</body>

</html>
