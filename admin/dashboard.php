<?php

session_start();

if(!isset($_SESSION['login'])) {
    header("Location: ../auth/login.php");
}

include '../config/koneksi.php';

# TAMBAH DATA
if(isset($_POST['tambah'])) {

    $nama = $_POST['nama_buah'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file(
        $tmp,
        "../assets/uploads/" . $gambar
    );

    mysqli_query($conn,
        "INSERT INTO produk
        VALUES(
            NULL,
            '$nama',
            '$harga',
            '$deskripsi',
            '$gambar'
        )"
    );

    header("Location: dashboard.php");
}

# HAPUS DATA
if(isset($_GET['hapus'])) {

    $id = $_GET['hapus'];

    mysqli_query($conn,
        "DELETE FROM produk
        WHERE id='$id'"
    );

    header("Location: dashboard.php");
}

# EDIT DATA
if(isset($_POST['edit'])) {

    $id = $_POST['id'];
    $nama = $_POST['nama_buah'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];

    if($_FILES['gambar']['name'] != "") {

        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];

        move_uploaded_file(
            $tmp,
            "../assets/uploads/" . $gambar
        );

        mysqli_query($conn,
            "UPDATE produk SET
            nama_buah='$nama',
            harga='$harga',
            deskripsi='$deskripsi',
            gambar='$gambar'
            WHERE id='$id'"
        );

    } else {

        mysqli_query($conn,
            "UPDATE produk SET
            nama_buah='$nama',
            harga='$harga',
            deskripsi='$deskripsi'
            WHERE id='$id'"
        );
    }

    header("Location: dashboard.php");
}

$data = mysqli_query($conn,
    "SELECT * FROM produk"
);

?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Dashboard Admin</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- FONT -->

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <style>

        body{
            background: linear-gradient(
                to bottom,
                #f8fff5,
                #eefcef
            );

            font-family: 'Poppins', sans-serif;

            min-height: 100vh;
        }

        /* NAVBAR */

        .navbar{

            background: rgba(255,255,255,0.9);

            backdrop-filter: blur(10px);

            border-bottom: 1px solid #e8f5e9;

            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }

        .logo{

            font-weight: bold;

            color: #27ae60;

            font-size: 24px;
        }

        /* HEADER */

        .dashboard-box{

            background: linear-gradient(
                135deg,
                rgb(0, 95, 25),
                #044816ff
            );

            border-radius: 25px;

            padding: 35px;

            position: relative;

            overflow: hidden;

            margin-bottom: 30px;

            box-shadow: 0 10px 25px rgba(46,204,113,0.1);
        }

        .dashboard-box::before{

            content: "🍉 🍓 🍍 🍇";

            position: absolute;

            right: 20px;
            top: 15px;

            font-size: 45px;
        }

        .dashboard-title{

            font-weight: bold;

            color: white;

            font-size: 40px;
        }

        .dashboard-subtitle{

            color: #d1d5db;
        }

        /* BUTTON */

        .btn-tambah{

            background: #facc15;

            color: #14532d;

            border: none;

            border-radius: 15px;

            padding: 12px 20px;

            font-weight: 600;

            transition: 0.3s;
        }

        .btn-tambah:hover{

            transform: translateY(-2px);

            color: #14532d;

            background: #fde047;

            box-shadow: 0 8px 20px rgba(250,204,21,0.3);
        }

        /* TABLE CARD */

        .card-table{

            background: white;

            border-radius: 25px;

            padding: 25px;

            box-shadow: 0 5px 20px rgba(0,0,0,0.05);

            border: 1px solid #ecfdf3;
        }

        /* TABLE */

        .table thead th{

            border: none;

            color: #6b7280;

            font-size: 14px;

            text-transform: uppercase;
        }

        .table td{

            border-color: #f3f4f6;

            vertical-align: middle;

            padding: 18px 10px;
        }

        /* IMAGE */

        .gambar-buah{

            width: 70px;
            height: 70px;

            object-fit: cover;

            border-radius: 18px;

            border: 3px solid #dcfce7;

            transition: 0.3s;
        }

        .gambar-buah:hover{

            transform: scale(1.05);
        }

        /* PRODUCT */

        .nama-produk{

            font-weight: 600;

            color: #1f2937;
        }

        .harga{

            color: #16a34a;

            font-weight: bold;

            font-size: 17px;
        }

        .deskripsi{

            color: #6b7280;

            font-size: 14px;
        }

        /* ICON BUTTON */

        .aksi-btn{

            width: 38px;
            height: 38px;

            border-radius: 12px;

            border: none;

            transition: 0.3s;
        }

        .edit-btn{

            background: #fff7ed;

            color: #f59e0b;
        }

        .hapus-btn{

            background: #fef2f2;

            color: #ef4444;

            display: inline-flex;
            justify-content: center;
            align-items: center;

            text-decoration: none;
        }

        .aksi-btn:hover{

            transform: scale(1.1);
        }

        /* MODAL */

        .modal-content{

            border-radius: 25px;

            border: none;
        }

        .modal-header{

            background: #f0fdf4;

            border-radius: 25px 25px 0 0;
        }

        .form-control{

            border-radius: 14px;

            padding: 12px;
        }

        /* BADGE */

        .badge-fresh{

            background: #dcfce7;

            color: #166534;

            padding: 8px 15px;

            border-radius: 20px;

            font-size: 13px;

            display: inline-block;

            margin-top: 10px;
        }

    </style>

</head>
<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg navbar-light py-3">

    <div class="container">

        <span class="logo">

            🍉 Toko Buah Segar

        </span>

        <div>

            <a href="logout.php"
               class="btn btn-outline-success rounded-pill px-4">

                <i class="bi bi-box-arrow-right"></i>
                Logout

            </a>

        </div>

    </div>

</nav>

<!-- CONTENT -->

<div class="container mt-5">

    <div class="dashboard-box d-flex justify-content-between align-items-center">

        <div>

            <h1 class="dashboard-title">

                Dashboard Admin 🍓

            </h1>

            <p class="dashboard-subtitle">

                Kelola produk buah segar dengan mudah dan menyenangkan

            </p>

            <div class="badge-fresh">

                Fresh Fruit Store Management

            </div>

        </div>

        <!-- BUTTON MODAL -->

        <button class="btn btn-tambah"
                data-bs-toggle="modal"
                data-bs-target="#modalTambah">

            <i class="bi bi-plus-lg"></i>
            Tambah Produk

        </button>

    </div>

    <!-- TABLE -->

    <div class="card-table">

        <table class="table align-middle">

            <thead>

                <tr>

                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Aksi</th>

                </tr>

            </thead>

            <tbody>

                <?php
                while($d = mysqli_fetch_array($data)) {
                ?>

                <tr>

                    <td>

                        <div class="d-flex align-items-center">

                            <img src="../assets/uploads/<?= $d['gambar']; ?>"
                                 class="gambar-buah me-3">

                            <div>

                                <div class="nama-produk">

                                    <?= $d['nama_buah']; ?>

                                </div>

                                <small class="text-muted">

                                    Fresh Fruit

                                </small>

                            </div>

                        </div>

                    </td>

                    <td class="harga">

                        Rp <?= number_format($d['harga']); ?>

                    </td>

                    <td class="deskripsi">

                        <?= $d['deskripsi']; ?>

                    </td>

                    <td class="text-center">

                        <button class="aksi-btn edit-btn"
                                data-bs-toggle="modal"
                                data-bs-target="#edit<?= $d['id']; ?>">

                            <i class="bi bi-pencil-fill"></i>

                        </button>

                        <a href="?hapus=<?= $d['id']; ?>"
                           class="aksi-btn hapus-btn"
                           onclick="return confirm('Yakin hapus data?')">

                            <i class="bi bi-trash-fill"></i>

                        </a>

                    </td>

                </tr>

                <!-- MODAL EDIT -->

                <div class="modal fade"
                     id="edit<?= $d['id']; ?>">

                    <div class="modal-dialog">

                        <div class="modal-content">

                            <div class="modal-header">

                                <h5>Edit Produk 🍇</h5>

                                <button class="btn-close"
                                        data-bs-dismiss="modal">
                                </button>

                            </div>

                            <div class="modal-body">

                                <form method="POST"
                                      enctype="multipart/form-data">

                                    <input type="hidden"
                                           name="id"
                                           value="<?= $d['id']; ?>">

                                    <div class="mb-3">

                                        <input type="text"
                                               name="nama_buah"
                                               class="form-control"
                                               value="<?= $d['nama_buah']; ?>">

                                    </div>

                                    <div class="mb-3">

                                        <input type="number"
                                               name="harga"
                                               class="form-control"
                                               value="<?= $d['harga']; ?>">

                                    </div>

                                    <div class="mb-3">

                                        <textarea name="deskripsi"
                                                  class="form-control"><?= $d['deskripsi']; ?></textarea>

                                    </div>

                                    <div class="mb-3">

                                        <input type="file"
                                               name="gambar"
                                               class="form-control">

                                    </div>

                                    <button name="edit"
                                            class="btn btn-success w-100 rounded-pill">

                                        Update Produk

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

                <?php } ?>

            </tbody>

        </table>

    </div>

</div>

<!-- MODAL TAMBAH -->

<div class="modal fade"
     id="modalTambah">

    <div class="modal-dialog">

        <div class="modal-content">

            <div class="modal-header">

                <h5>Tambah Produk 🍍</h5>

                <button class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <form method="POST"
                      enctype="multipart/form-data">

                    <div class="mb-3">

                        <input type="text"
                               name="nama_buah"
                               class="form-control"
                               placeholder="Nama Buah"
                               required>

                    </div>

                    <div class="mb-3">

                        <input type="number"
                               name="harga"
                               class="form-control"
                               placeholder="Harga"
                               required>

                    </div>

                    <div class="mb-3">

                        <textarea name="deskripsi"
                                  class="form-control"
                                  placeholder="Deskripsi"
                                  required></textarea>

                    </div>

                    <div class="mb-3">

                        <input type="file"
                               name="gambar"
                               class="form-control"
                               required>

                    </div>

                    <button name="tambah"
                            class="btn btn-success w-100 rounded-pill">

                        Simpan Produk

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>