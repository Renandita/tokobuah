<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Login Admin</title>

    <!-- Bootstrap -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>

        body{
            margin: 0;
            padding: 0;

            background: linear-gradient(
                rgba(0,128,0,0.7),
                rgba(34,139,34,0.7)
            ),
            url('https://images.unsplash.com/photo-1610832958506-aa56368176cf');

            background-size: cover;
            background-position: center;

            height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            font-family: Arial, sans-serif;
        }

        .login-card{

            width: 400px;

            background: white;

            border-radius: 20px;

            padding: 35px;

            box-shadow: 0 5px 20px rgba(0,0,0,0.2);

            position: relative;

            overflow: hidden;
        }

        .buah-icon{

            font-size: 60px;

            text-align: center;

            margin-bottom: 10px;
        }

        .judul{

            text-align: center;

            font-weight: bold;

            color: green;

            margin-bottom: 25px;
        }

        .form-control{

            border-radius: 12px;

            padding: 12px;
        }

        .btn-login{

            background: green;

            color: white;

            border-radius: 12px;

            padding: 10px;

            font-weight: bold;

            transition: 0.3s;

            border: none;
        }

        .btn-login:hover{

            background: darkgreen;
        }

        .fruit-decor{

            position: absolute;

            font-size: 30px;

            opacity: 0.15;
        }

        .fruit1{
            top: 10px;
            left: 15px;
        }

        .fruit2{
            top: 20px;
            right: 20px;
        }

        .fruit3{
            bottom: 20px;
            left: 25px;
        }

        .fruit4{
            bottom: 15px;
            right: 20px;
        }

        .info-login{

            text-align: center;

            margin-top: 20px;

            font-size: 14px;

            color: #666;
        }

    </style>

</head>
<body>

    <div class="login-card">

        <!-- ICON DEKORASI -->

        <div class="fruit-decor fruit1">🍎</div>
        <div class="fruit-decor fruit2">🍊</div>
        <div class="fruit-decor fruit3">🍉</div>
        <div class="fruit-decor fruit4">🍇</div>

        <!-- ICON UTAMA -->

        <div class="buah-icon">

            🍍

        </div>

        <h2 class="judul">

            Toko Buah Segar

        </h2>

        <!-- ALERT ERROR -->

        <?php
        if(isset($_SESSION['error'])) {
        ?>

        <div class="alert alert-danger">

            <?= $_SESSION['error']; ?>

        </div>

        <?php
        unset($_SESSION['error']);
        }
        ?>

        <!-- FORM LOGIN -->

        <form action="proses_login.php"
              method="POST">

            <div class="mb-3">

                <label class="mb-2">

                    <i class="bi bi-person-fill"></i>
                    Username

                </label>

                <input type="text"
                       name="username"
                       class="form-control"
                       placeholder="Masukkan Username"
                       required>

            </div>

            <div class="mb-3">

                <label class="mb-2">

                    <i class="bi bi-lock-fill"></i>
                    Password

                </label>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Masukkan Password"
                       required>

            </div>

            <button type="submit"
                    class="btn btn-login w-100">

                <i class="bi bi-box-arrow-in-right"></i>
                Login

            </button>

        </form>

        <div class="info-login">

            🍓 Login sebagai Admin 🍓

        </div>

    </div>

</body>
</html>