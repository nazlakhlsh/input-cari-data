<?php
$host_db    = "localhost";
$user_db    = "root";
$pass_db    = "";
$nama_db    = "database-raywhite-cinere";
$koneksi    = mysqli_connect($host_db, $user_db, $pass_db, $nama_db);

$sukses = "";
$katakunci = (isset($_GET['katakunci'])) ? $_GET['katakunci'] : "";
if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}

// Fungsi Delete
if ($op == 'delete') {
    $ID = $_GET['ID'];
    $sql1 = "DELETE FROM property_jakbar WHERE ID = '$ID'";
    $q1 = mysqli_query($koneksi, $sql1);
    if ($q1) {
        $sukses = "Berhasil hapus data";
    } else {
        $sukses = "Gagal hapus data: " . mysqli_error($koneksi);
    }
}

// Fungsi Edit
if ($op == 'edit') {
    $ID = $_GET['ID'];
    $sql1 = "SELECT * FROM property_jakbar WHERE ID = '$ID'";
    $q1 = mysqli_query($koneksi, $sql1);
    if (mysqli_num_rows($q1) > 0) {
        $r1 = mysqli_fetch_array($q1);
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
    } else {
        $sukses = "Data tidak ditemukan";
    }
}

// Proses Simpan Data Hasil Edit
if (isset($_POST['simpan'])) {
    $ID                 = $_POST['ID'];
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

    $sql2 = "UPDATE property_jakbar SET Data = '$Data', Tanggal = '$Tanggal', Wilayah = '$Wilayah', Nama_ME = '$Nama_ME', Alamat_Properti = '$Alamat_Properti', Jenis_Properti = '$Jenis_Properti', H_Jual = '$H_Jual', H_Sewa = '$H_Sewa', LT = '$LT', LB = '$LB', KT = '$KT', KM = '$KM', Lnt = '$Lnt', AC = '$AC', Listrik = '$Listrik', Sertifikat = '$Sertifikat', Form = '$Form', Nama_Vendor = '$Nama_Vendor', No_Telp = '$No_Telp', TTD_Vendor = '$TTD_Vendor', Orientasi = '$Orientasi', Keterangan = '$Keterangan', Fee = '$Fee', StatusP = '$StatusP' WHERE ID = '$ID'";

    $q2 = mysqli_query($koneksi, $sql2);
    if ($q2) {
        $sukses = "Data berhasil diperbarui";
    } else {
        $sukses = "Gagal memperbarui data: " . mysqli_error($koneksi);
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

        .table {
            width: 100%;
            /* Membuat tabel menggunakan 100% dari lebar container */
        }

        th,
        td {
            padding: 12px;
            /* Menambahkan padding pada setiap sel */
        }

        th.col-1,
        td.col-1 {
            width: 10%;
            /* Mengatur lebar kolom tanggal dan aksi */
        }

        th,
        td {
            word-wrap: break-word;
            /* Jika teks terlalu panjang, memecahnya ke baris berikutnya */
        }

        /* Mengatur lebar kolom lainnya */
        th:nth-child(2),
        td:nth-child(2) {
            width: 15%;
        }

        /* Wilayah */
        th:nth-child(3),
        td:nth-child(3) {
            width: 12%;
        }

        /* Nama ME */
        th:nth-child(4),
        td:nth-child(4) {
            width: 20%;
        }

        /* Alamat Properti */
        th:nth-child(5),
        td:nth-child(5) {
            width: 12%;
        }

        /* Jenis Properti */
        th:nth-child(6),
        td:nth-child(6) {
            width: 10%;
        }

        /* H. Jual */
        th:nth-child(7),
        td:nth-child(7) {
            width: 10%;
        }

        /* H. Sewa */
        th:nth-child(8),
        td:nth-child(8) {
            width: 12%;
        }

        /* Nama Vendor */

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
        <h2> Jakarta Barat </h2>
        <div class="mb-3 row">
            <a href="admin.php">
                << Back to Admin Page </a>
        </div>

        <?php
        if ($sukses) {
        ?>
            <div class="alert alert-primary" role="alert">
                <?php echo $sukses ?>
            </div>
        <?php
        }
        ?>
        <form class="row g-3" method="get">
            <div class="col-auto">
                <input type="text" class="form-control" placeholder="Enter Keywords" name="katakunci" value="<?php echo $katakunci ?>" />
            </div>
            <div class="col-auto">
                <input type="submit" name="cari" value="Search for Data" class="btn btn-secondary" />
            </div>
        </form>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th class="col-1">Tanggal</th>
                    <th>Wilayah</th>
                    <th>Nama ME</th>
                    <th>Alamat Properti</th>
                    <th>Jenis Properti</th>
                    <th>H. Jual</th>
                    <th>H. Sewa</th>
                    <th>Nama Vendor</th>
                    <th class="col-1">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sqltambahan = "";
                $per_halaman = 100;
                if ($katakunci != '') {
                    $array_katakunci = explode(" ", $katakunci);
                    for ($x = 0; $x < count($array_katakunci); $x++) {
                        $sqlcari[] = "(Alamat_Properti like'%" . $array_katakunci[$x] . "%')";
                    }
                    $sqltambahan = " where " . implode(" or ", $sqlcari);
                }
                $sql1       = "select * from property_jakbar $sqltambahan";
                $page       = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                $mulai      = ($page > 1) ? ($page * $per_halaman) - $per_halaman : 0;
                $q1         = mysqli_query($koneksi, $sql1);
                $total      = mysqli_num_rows($q1);
                $pages      = ceil($total / $per_halaman);
                $nomor      = $mulai + 1;
                $sql1       = $sql1 . " order by ID desc limit $mulai,$per_halaman";

                $q1         = mysqli_query($koneksi, $sql1);

                while ($r1 = mysqli_fetch_array($q1)) {
                ?>
                    <tr>
                        <td><?php echo $r1['Tanggal'] ?></td>
                        <td><?php echo $r1['Wilayah'] ?></td>
                        <td><?php echo $r1['Nama_ME'] ?></td>
                        <td><?php echo $r1['Alamat_Properti'] ?></td>
                        <td><?php echo $r1['Jenis_Properti'] ?></td>
                        <td><?php echo $r1['H_Jual'] ?></td>
                        <td><?php echo $r1['H_Sewa'] ?></td>
                        <td><?php echo $r1['Nama_Vendor'] ?></td>
                        <td>
                            <a href="edit-jakbar.php?ID=<?php echo $r1['ID'] ?>">
                                <span class="badge bg-warning text-dark">Edit</span>
                            </a>

                            <a href="admin-jakbar.php?op=delete&ID=<?php echo $r1['ID'] ?>" onclick="return confirm('Apakah yakin mau hapus data?')">
                                <span class="badge bg-danger">Delete</span>
                            </a>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>

        <nav aria-label="Page navigation example">
            <ul class="pagination">
                <?php
                $cari = (isset($_GET['cari'])) ? $_GET['cari'] : "";

                // Tentukan jumlah halaman yang akan ditampilkan sebelum dan sesudah halaman aktif
                $jumlah_tampil = 5; // Jumlah halaman sebelum dan sesudah halaman aktif
                $awal = max(1, $page - $jumlah_tampil);
                $akhir = min($page + $jumlah_tampil, $pages);

                // Tampilkan navigasi ke halaman sebelumnya
                if ($page > 1) {
                ?>
                    <li class="page-item">
                        <a class="page-link" href="admin-jakbar.php?katakunci=<?php echo $katakunci ?>&cari=<?php echo $cari ?>&page=<?php echo ($page - 1) ?>">Previous</a>
                    </li>
                <?php
                }

                // Tampilkan halaman-halaman yang sesuai
                for ($i = $awal; $i <= $akhir; $i++) {
                ?>
                    <li class="page-item <?php echo ($i == $page) ? 'active' : '' ?>">
                        <a class="page-link" href="admin-jakbar.php?katakunci=<?php echo $katakunci ?>&cari=<?php echo $cari ?>&page=<?php echo $i ?>"><?php echo $i ?></a>
                    </li>
                <?php
                }

                // Tampilkan navigasi ke halaman berikutnya
                if ($page < $pages) {
                ?>
                    <li class="page-item">
                        <a class="page-link" href="admin-jakbar.php?katakunci=<?php echo $katakunci ?>&cari=<?php echo $cari ?>&page=<?php echo ($page + 1) ?>">Next</a>
                    </li>
                <?php
                }
                ?>
            </ul>
        </nav>
    </main>

    <footer>
        <div>© 2024 Ray White Cinere</div>
    </footer>
</body>

</html>