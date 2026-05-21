<?php

session_start();

$username = $_POST['username'];
$password = $_POST['password'];

if($username == "admin" && $password == "admin123") {

    $_SESSION['login'] = true;

    header("Location: ../admin/dashboard.php");

} else {

    $_SESSION['error'] = "Username atau Password salah!";

    header("Location: login.php");

}

?>