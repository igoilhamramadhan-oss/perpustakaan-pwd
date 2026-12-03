<?php
// Taruh di BARIS PERTAMA setiap halaman yang harus login :
// <?php require once "atuh.php";
// echo $_SESSION['user_id'];

if(session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}