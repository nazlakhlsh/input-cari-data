<?php
$host_db    = "localhost";
$user_db    = "root";
$pass_db    = "";
$nama_db    = "database-raywhite-cinere";
$koneksi    = mysqli_connect($host_db, $user_db, $pass_db, $nama_db);

$Data               = "";
$Tanggal            = "";
$Wilayah            = "";
$Nama_ME            = "";
$Alamat_Properti    = "";
$Jenis_Properti     = "";
$H_Jual             = "";
$H_Sewa             = "";
$LT                 = "";
$LB                 = "";
$KT                 = "";
$KM                 = "";
$Lnt                = "";
$AC                 = "";
$Listrik            = "";
$Sertifikat         = "";
$Form               = "";
$Nama_Vendor        = "";
$No_Telp            = "";
$TTD_Vendor         = "";
$Orientasi          = "";
$Keterangan         = "";
$Fee                = "";
$StatusP            = "";
$sukses             = "";
$error              = "";
$table              = "";

// Mendapatkan data ID dari URL untuk keperluan edit
if (isset($_GET['ID'])) {
    $ID = $_GET['ID'];
} else {
    $ID = "";
}

if ($ID != "") {
    // Daftar tabel untuk pencarian data berdasarkan ID
    $tables = [
        "property_depok",
        "property_jaksel",
        "property_jakbar",
        "property_jaktim",
        "property_jakut",
        "property_jakpus",
        "property_tangsel",
        "property_daerah"
    ];

    // Iterasi untuk menemukan tabel yang tepat berdasarkan ID
    foreach ($tables as $tbl) {
        $sql1 = "SELECT * FROM $tbl WHERE ID = '$ID'";
        $q1 = mysqli_query($koneksi, $sql1);
        if ($q1 && mysqli_num_rows($q1) > 0) {
            $r1 = mysqli_fetch_array($q1);
            $table = $tbl;
            $Data = $r1['Data'];
            $Tanggal = $r1['Tanggal'];
            $Wilayah = $r1['Wilayah'];
            $Nama_ME = $r1['Nama_ME'];
            $Alamat_Properti = $r1['Alamat_Properti'];
            $Jenis_Properti = $r1['Jenis_Properti'];
            $H_Jual = $r1['H_Jual'];
            $H_Sewa = $r1['H_Sewa'];
            $LT = $r1['LT'];
            $LB = $r1['LB'];
            $KT = $r1['KT'];
            $KM = $r1['KM'];
            $Lnt = $r1['Lnt'];
            $AC = $r1['AC'];
            $Listrik = $r1['Listrik'];
            $Sertifikat = $r1['Sertifikat'];
            $Form = $r1['Form'];
            $Nama_Vendor = $r1['Nama_Vendor'];
            $No_Telp = $r1['No_Telp'];
            $TTD_Vendor = $r1['TTD_Vendor'];
            $Orientasi = $r1['Orientasi'];
            $Keterangan = $r1['Keterangan'];
            $Fee = $r1['Fee'];
            $StatusP = $r1['StatusP'];
            break;
        }
    }

    if ($table == "") {
        $error = "Data tidak ditemukan di tabel mana pun!";
    }
}

if (isset($_POST['simpan'])) {
    $Data               = $_POST['Data'];
    $Tanggal            = $_POST['Tanggal'];
    $Wilayah            = $_POST['Wilayah'];
    $Nama_ME            = $_POST['Nama_ME'];
    $Alamat_Properti    = $_POST['Alamat_Properti'];
    $Jenis_Properti     = $_POST['Jenis_Properti'];
    $H_Jual             = $_POST['H_Jual'];
    $H_Sewa             = $_POST['H_Sewa'];
    $LT                 = $_POST['LT'];
    $LB                 = $_POST['LB'];
    $KT                 = $_POST['KT'];
    $KM                 = $_POST['KM'];
    $Lnt                = $_POST['Lnt'];
    $AC                 = $_POST['AC'];
    $Listrik            = $_POST['Listrik'];
    $Sertifikat         = $_POST['Sertifikat'];
    $Form               = $_POST['Form'];
    $Nama_Vendor        = $_POST['Nama_Vendor'];
    $No_Telp            = $_POST['No_Telp'];
    $TTD_Vendor         = $_POST['TTD_Vendor'];
    $Orientasi          = $_POST['Orientasi'];
    $Keterangan         = $_POST['Keterangan'];
    $Fee                = $_POST['Fee'];
    $StatusP            = $_POST['StatusP'];

    if ($Tanggal == '' || $Wilayah == '' || $Nama_ME == '') {
        $error = "Silakan masukkan semua data";
    } else {
        if ($ID != "" && $table != "") {
            // Jika ID ada, lakukan update
            $sql1 = "UPDATE $table SET Data = '$Data', Tanggal = '$Tanggal', Wilayah = '$Wilayah', Nama_ME = '$Nama_ME', Alamat_Properti = '$Alamat_Properti', Jenis_Properti = '$Jenis_Properti', H_Jual = '$H_Jual', H_Sewa = '$H_Sewa', LT = '$LT', LB = '$LB', KT = '$KT', KM = '$KM', Lnt = '$Lnt', AC = '$AC', Listrik = '$Listrik', Sertifikat = '$Sertifikat', Form = '$Form', Nama_Vendor = '$Nama_Vendor', No_Telp = '$No_Telp', TTD_Vendor = '$TTD_Vendor', Orientasi = '$Orientasi', Keterangan = '$Keterangan', Fee = '$Fee', StatusP = '$StatusP' WHERE ID = '$ID'";
            $q1 = mysqli_query($koneksi, $sql1);
            if ($q1) {
                $sukses = "Data berhasil diperbarui!";
            } else {
                $error = "Gagal memperbarui data: " . mysqli_error($koneksi);
            }
        } else {
            // Pilih tabel berdasarkan nilai dari 'Data'
            switch ($Data) {
                case 'Depok':
                    $table = "property_depok";
                    break;
                case 'JakSel':
                    $table = "property_jaksel";
                    break;
                case 'JakBar':
                    $table = "property_jakbar";
                    break;
                case 'JakTim':
                    $table = "property_jaktim";
                    break;
                case 'JakUt':
                    $table = "property_jakut";
                    break;
                case 'JakPus':
                    $table = "property_jakpus";
                    break;
                case 'TangSel':
                    $table = "property_tangsel";
                    break;
                case 'Daerah':
                    $table = "property_daerah";
                    break;
                default:
                    $error = "Data tidak valid!";
                    break;
            }

            if (empty($error)) {
                // Insert data baru jika tidak dalam mode edit
                $sql1 = "INSERT INTO $table (Data,Tanggal,Wilayah,Nama_ME,Alamat_Properti,Jenis_Properti,H_Jual,H_Sewa,LT,LB,KT,KM,Lnt,AC,Listrik,Sertifikat,Form,Nama_Vendor,No_Telp,TTD_Vendor,Orientasi,Keterangan,Fee,StatusP)
                        VALUES ('$Data','$Tanggal','$Wilayah','$Nama_ME','$Alamat_Properti','$Jenis_Properti','$H_Jual','$H_Sewa','$LT','$LB','$KT','$KM','$Lnt','$AC','$Listrik','$Sertifikat','$Form','$Nama_Vendor','$No_Telp','$TTD_Vendor','$Orientasi','$Keterangan','$Fee','$StatusP')";

                $q1 = mysqli_query($koneksi, $sql1);
                if ($q1) {
                    $sukses = "Sukses memasukkan data ke tabel $table";
                } else {
                    $error  = "Gagal memasukkan data";
                }
            }
        }
    }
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
            /* Tambahkan jarak di atas h2 */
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
        <h2> Input Data </h2>
        <div class="mb-3 row">
            <a href="admin.php">
                << Back to Admin Page </a>
        </div>
        <?php
        if ($error) {
        ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $error ?>
            </div>
        <?php
        }
        ?>
        <?php
        if ($sukses) {
        ?>
            <div class="alert alert-success" role="alert">
                <?php echo $sukses ?>
            </div>
        <?php
        }
        ?>
        <form action="" method="post">
            <div class="mb-3 row">
                <label for="Data" class="col-sm-2 col-form-label">Data</label>
                <div class="col-sm-10">
                    <select class="form-select" id="Data" name="Data">
                        <option value="">-- Pilih Data --</option>
                        <option value="Depok" <?php if ($Data == 'Depok') echo 'selected'; ?>>Depok</option>
                        <option value="JakSel" <?php if ($Data == 'JakSel') echo 'selected'; ?>>Jakarta Selatan</option>
                        <option value="JakBar" <?php if ($Data == 'JakBar') echo 'selected'; ?>>Jakarta Barat</option>
                        <option value="JakTim" <?php if ($Data == 'JakTim') echo 'selected'; ?>>Jakarta Timur</option>
                        <option value="JakUt" <?php if ($Data == 'JakUt') echo 'selected'; ?>>Jakarta Utara</option>
                        <option value="JakPus" <?php if ($Data == 'JakPus') echo 'selected'; ?>>Jakarta Pusat</option>
                        <option value="TangSel" <?php if ($Data == 'TangSel') echo 'selected'; ?>>Tangerang Selatan</option>
                        <option value="Daerah" <?php if ($Data == 'Daerah') echo 'selected'; ?>>Daerah</option>
                    </select>
                </div>
            </div>
            <div class="mb-3 row">
                <label for="Tanggal" class="col-sm-2 col-form-label">Tanggal</label>
                <div class="col-sm-10">
                    <input type="date" class="form-control" id="Tanggal" value="<?php echo $Tanggal ?>" name="Tanggal">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="Wilayah" class="col-sm-2 col-form-label">Wilayah</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="Wilayah" value="<?php echo $Wilayah ?>" name="Wilayah">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="Nama_ME" class="col-sm-2 col-form-label">Nama ME</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="Nama_ME" value="<?php echo $Nama_ME ?>" name="Nama_ME">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="Alamat_Properti" class="col-sm-2 col-form-label">Alamat Properti</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="Alamat_Properti" value="<?php echo $Alamat_Properti ?>" name="Alamat_Properti">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="Jenis_Properti" class="col-sm-2 col-form-label">Jenis Properti</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="Jenis_Properti" value="<?php echo $Jenis_Properti ?>" name="Jenis_Properti">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="H_Jual" class="col-sm-2 col-form-label">H. Jual</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="H_Jual" value="<?php echo $H_Jual ?>" name="H_Jual">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="H_Sewa" class="col-sm-2 col-form-label">H. Sewa</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="H_Sewa" value="<?php echo $H_Sewa ?>" name="H_Sewa">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="LT" class="col-sm-2 col-form col-form-label">LT</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="LT" value="<?php echo $LT ?>" name="LT">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="LB" class="col-sm-2 col-form col-form-label">LB</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="LB" value="<?php echo $LB ?>" name="LB">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="KT" class="col-sm-2 col-form col-form-label">KT</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="KT" value="<?php echo $KT ?>" name="KT">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="KM" class="col-sm-2 col-form col-form-label">KM</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="KM" value="<?php echo $KM ?>" name="KM">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="Lnt" class="col-sm-2 col-form col-form-label">Lnt</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="Lnt" value="<?php echo $Lnt ?>" name="Lnt">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="AC" class="col-sm-2 col-form col-form-label">AC</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="AC" value="<?php echo $AC ?>" name="AC">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="Listrik" class="col-sm-2 col-form col-form-label">Listrik</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="Listrik" value="<?php echo $Listrik ?>" name="Listrik">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="Sertifikat" class="col-sm-2 col-form col-form-label">Sertifikat</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="Sertifikat" value="<?php echo $Sertifikat ?>" name="Sertifikat">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="Form" class="col-sm-2 col-form col-form-label">Form</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="Form" value="<?php echo $Form ?>" name="Form">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="Nama_Vendor" class="col-sm-2 col-form col-form-label">Nama Vendor</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="Nama_Vendor" value="<?php echo $Nama_Vendor ?>" name="Nama_Vendor">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="No_Telp" class="col-sm-2 col-form col-form-label">No Telp</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="No_Telp" value="<?php echo $No_Telp ?>" name="No_Telp">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="TTD_Vendor" class="col-sm-2 col-form col-form-label">TTD Vendor</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="TTD_Vendor" value="<?php echo $TTD_Vendor ?>" name="TTD Vendor">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="Orientasi" class="col-sm-2 col-form col-form-label">Orientasi</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="Orientasi" value="<?php echo $Orientasi ?>" name="Orientasi">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="Keterangan" class="col-sm-2 col-form col-form-label">Keterangan</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="Keterangan" value="<?php echo $Keterangan ?>" name="Keterangan">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="Fee" class="col-sm-2 col-form col-form-label">Fee</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="Fee" value="<?php echo $Fee ?>" name="Fee">
                </div>
            </div>
            <div class="mb-3 row">
                <label for="StatusP" class="col-sm-2 col-form col-form-label">Status</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" id="StatusP" value="<?php echo $StatusP ?>" name="StatusP">
                </div>
            </div>
            <div class="mb-3 row">
                <div class="col-sm-2">
                    <div class="col-sm-10">
                        <input type="submit" name="simpan" value="Simpan Data" class="btn btn-primary" />
                    </div>
                </div>
            </div>
        </form>
    </main>

    <footer>
        <div>© 2024 Ray White Cinere</div>
    </footer>
</body>

</html>