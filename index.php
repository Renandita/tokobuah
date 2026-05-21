<?php

include 'config/koneksi.php';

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

    <title>Toko Buah Segar</title>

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

        *{
            font-family: 'Poppins', sans-serif;
        }

        body{
            background: #f6fff7;
        }

        /* NAVBAR */

        .navbar{

            background: white;

            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .navbar-brand{

            color: #198754 !important;

            font-size: 22px;

            font-weight: bold;
        }

        .btn-login{

            background: #198754;

            color: white;

            border-radius: 30px;

            padding: 8px 20px;

            font-size: 14px;

            transition: 0.3s;
        }

        .btn-login:hover{

            background: #146c43;

            color: white;
        }

        /* HERO */

        .hero{

            background:
            linear-gradient(
                rgba(0,0,0,0.55),
                rgba(0,0,0,0.55)
            ),

            url('https://images.unsplash.com/photo-1619566636858-adf3ef46400b');

            background-size: cover;

            background-position: center;

            padding: 80px 20px;

            border-radius: 0 0 30px 30px;
        }

        .hero h1{

            font-size: 42px;

            font-weight: bold;

            color: white;
        }

        .hero p{

            color: #f1f5f9;

            font-size: 15px;
        }

        .btn-shop{

            background: #facc15;

            color: #14532d;

            border-radius: 30px;

            padding: 10px 22px;

            font-weight: bold;

            margin-top: 10px;

            border: none;
        }

        .btn-shop:hover{

            background: #fde047;

            color: #14532d;
        }

        /* TITLE */

        .title-section{

            font-size: 28px;

            font-weight: bold;

            color: #14532d;
        }

        .subtitle-section{

            color: #6b7280;

            font-size: 14px;
        }

        /* CARD */

        .card-buah{

            border: none;

            border-radius: 18px;

            overflow: hidden;

            transition: 0.3s;

            background: white;

            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .card-buah:hover{

            transform: translateY(-4px);
        }

        .gambar-buah{

            height: 140px;

            object-fit: cover;
        }

        .badge-fresh{

            position: absolute;

            top: 10px;
            left: 10px;

            background: #22c55e;

            color: white;

            padding: 4px 10px;

            border-radius: 20px;

            font-size: 11px;
        }

        .nama-buah{

            font-weight: 600;

            color: #14532d;

            font-size: 16px;
        }

        .harga{

            font-size: 17px;

            font-weight: bold;

            color: #16a34a;
        }

        .deskripsi{

            font-size: 12px;

            color: #6b7280;

            min-height: 35px;
        }

        .btn-beli{

            background: linear-gradient(
                135deg,
                #16a34a,
                #22c55e
            );

            border: none;

            border-radius: 10px;

            padding: 8px;

            color: white;

            font-size: 13px;

            font-weight: 600;
        }

        .btn-beli:hover{

            color: white;

            opacity: 0.9;
        }

        /* INFO */

        .info-box{

            background: white;

            border-radius: 18px;

            padding: 20px;

            text-align: center;

            box-shadow: 0 3px 12px rgba(0,0,0,0.05);

            height: 100%;
        }

        .info-icon{

            font-size: 35px;

            margin-bottom: 10px;
        }

        .info-box h5{

            font-size: 18px;
        }

        .info-box p{

            font-size: 13px;
        }

        /* FOOTER */

        footer{

            background: #14532d;

            color: white;

            margin-top: 50px;
        }

    </style>

</head>
<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg py-3">

    <div class="container">

        <a class="navbar-brand"
           href="#">

            🍉 Toko Buah Segar

        </a>

        <a href="auth/login.php"
           class="btn btn-login">

            <i class="bi bi-person-circle"></i>
            Login Admin

        </a>

    </div>

</nav>

<!-- HERO -->

<section class="hero">

    <div class="container text-center">

        <h1>

            Buah Segar &
            Berkualitas

        </h1>

        <p class="mt-3">

            Buah sehat dengan kualitas terbaik
            dan harga terjangkau 🍓

        </p>

        <a href="#produk"
           class="btn btn-shop">

            <i class="bi bi-basket-fill"></i>
            Belanja Sekarang

        </a>

    </div>

</section>

<!-- PRODUK -->

<div class="container mt-5"
     id="produk">

    <div class="text-left mb-4">

        <h2 class="title-section">

            Produk Kami 🍇

        </h2>

        <p class="subtitle-section">

            Pilihan buah favorit terbaik

        </p>

    </div>

    <div class="row g-3">

        <?php
        while($d = mysqli_fetch_array($data)) {
        ?>

        <div class="col-lg-2 col-md-3 col-sm-4 col-6">

            <div class="card card-buah h-100">

                <div class="position-relative">

                    <img src="assets/uploads/<?= $d['gambar']; ?>"
                         class="card-img-top gambar-buah">

                    <div class="badge-fresh">

                        Fresh

                    </div>

                </div>

                <div class="card-body d-flex flex-column p-3">

                    <div class="nama-buah mb-1">

                        <?= $d['nama_buah']; ?>

                    </div>

                    <div class="harga mb-2">

                        Rp <?= number_format($d['harga']); ?>

                    </div>

                    <p class="deskripsi">

                        <?= $d['deskripsi']; ?>

                    </p>

                    <div class="mt-auto">

                        <a href="#"
                           class="btn btn-beli w-100">

                            <i class="bi bi-cart-fill"></i>
                            Beli

                        </a>

                    </div>

                </div>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

<!-- FOOTER -->

<footer class="text-center p-3">

    <h6 class="fw-bold">

        🍉 Toko Buah Segar

    </h6>

    <small>

        © 2026 Fresh Fruit Everyday

    </small>

</footer>

<!-- Bootstrap JS -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>