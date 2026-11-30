<?php

require_once 'koneksi.php';

if($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: data.php');
    exit;
}

$id = $_POST['id'];

// if(!isset($id) || ctype_digit((string) $id)) {
//     die('ID anggota tidak valid');
// }

// query delete
$sql = 'DELETE FROM anggota WHERE id=?';

// menyiapka prepare statament
$stmt = mysqli_prepare($koneksi, $sql);

// mengikat parameter
mysqli_stmt_bind_param($stmt, 'i', $id);

// menjalankan query delete
if(mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header('Location: data.php');
    exit;
} else {
    die('Gagal menghapus data: ' . mysqli_stmt_error($stmt));
}