<?php
session_start();
require_once 'koneksi.php';

// if ($_SERVER['REQUEST_METHOD'] == 'GET') {
//     header('Location: data.php');
//     exit;
// }

$id = $_GET['id'];

$sql = 'SELECT * FROM anggota WHERE id = ?';

$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// memeriksa apaakah data ditemukan
// if (mysqli_num_rows($result) == 0) {
//     die('Data anggota tidak ditemukan');
// }

// merubah result menjadi array assosiatif
$baris = mysqli_fetch_assoc($result);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        h1 {
            color: #1f3864;
        }

        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
        }

        input[type="text"],
        select,
        textarea {
            width: 320px;
            padding: 6px;
        }

        button {
            margin-top: 16px;
            padding: 8px 20px;
        }

        .error {
            display: block;
            color: #c0392b;
            font-size: 14px;
            margin-top: 4px;
        }

        .sukses {
            background: #e6f4ea;
            border-left: 5px solid #2e7d32;
            padding: 10px;
            width: 320px;
        }

        table {
            border-collapse: collapse;
            margin-top: 12px;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 8px 14px;
            text-align: left;
        }

        th {
            background: #e9eef8;
        }
    </style>
</head>

<body>
    <h1>Edit Anggota</h1>
    <form action="proses_edit.php" method="post">
        <input type="hidden" name="id" value="<?= $baris['id']; ?>">

        <!-- Nomor Anggota -->
        <label for="no_anggota">Nomor Anggota</label>
        <input type="text" id="no_anggota" name="no_anggota" value="<?php echo htmlspecialchars($baris['no_anggota']); ?>">
        <span class="error"><?php echo $errors['no_anggota'] ?? ""; ?></span>

        <!-- Nama Lengkap -->
        <label for="nama_lengkap">Nama Lengkap</label>
        <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($baris['nama_lengkap']); ?>">
        <span class="error"><?php echo $errors['nama_lengkap'] ?? ""; ?></span>

        <!-- Email -->
        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($baris['email']); ?>">
        <span class="error"><?php echo $errors['email'] ?? ""; ?></span>

        <!-- Nomor HP -->
        <label for="no_hp">Nomor HP</label>
        <input type="text" id="no_hp" name="no_hp" value="<?php echo htmlspecialchars($baris['no_hp']); ?>">
        <span class="error"><?php echo $errors['no_hp'] ?? ""; ?></span>

        <!-- Jenis Anggota -->
        <label for="jenis_anggota">Jenis Anggota</label>
        <select id="jenis_anggota" name="jenis_anggota">
            <option value="">-- Pilih Jenis Anggota --</option>
            <option value="Mahasiswa" <?php if ($baris['jenis_anggota'] == "Mahasiswa") echo "selected"; ?>>Mahasiswa</option>
            <option value="Dosen" <?php if ($baris['jenis_anggota'] == "Dosen") echo "selected"; ?>>Dosen</option>
            <option value="Tenaga Kependidikan" <?php if ($baris['jenis_anggota'] == "Tenaga Kependidikan") echo "selected"; ?>>Tenaga Kependidikan</option>
        </select>
        <span class="error"><?php echo $errors['jenis_anggota'] ?? ""; ?></span>

        <!-- Alamat -->
        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" rows="4"><?php echo htmlspecialchars($baris['alamat']); ?></textarea>
        <span class="error"><?php echo $errors['alamat'] ?? ""; ?></span>

        <button type="submit">Simpan</button>
    </form>
</body>

</html>