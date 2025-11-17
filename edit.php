<?php
include 'koneksi.php';

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM alumni WHERE id_Alumni = '$id'");
$data = mysqli_fetch_assoc($query);

if (isset($_POST['submit'])) {
    $nama = $_POST['Nama_Lengkap'];
    $tahun = $_POST['Tahun_Lulus'];
    $jurusan = $_POST['Jurusan'];
    $pekerjaan = $_POST['Pekerjaan_Saat_Ini'];
    $telepon = $_POST['Nomor_Telepon'];
    $email = $_POST['Email'];
    $alamat = $_POST['Alamat'];

    $update = mysqli_query($conn, "UPDATE alumni SET 
        Nama_Lengkap='$nama',
        Tahun_Lulus='$tahun',
        Jurusan='$jurusan',
        Pekerjaan_Saat_Ini='$pekerjaan',
        Nomor_Telepon='$telepon',
        Email='$email',
        Alamat='$alamat'
        WHERE id_Alumni='$id'");

    if ($update) {
        header("Location: index.php");
    } else {
        echo "Gagal mengupdate data.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Edit Data Alumni</h2>
    <form method="POST">
        Nama Lengkap: <input type="text" name="Nama_Lengkap" value="<?= $data['Nama_Lengkap'] ?>"><br>
        Tahun Lulus: <input type="text" name="Tahun_Lulus" value="<?= $data['Tahun_Lulus'] ?>"><br>
        Jurusan: <input type="text" name="Jurusan" value="<?= $data['Jurusan'] ?>"><br>
        Pekerjaan Saat Ini: <input type="text" name="Pekerjaan_Saat_Ini" value="<?= $data['Pekerjaan_Saat_Ini'] ?>"><br>
        Nomor Telepon: <input type="text" name="Nomor_Telepon" value="<?= $data['Nomor_Telepon'] ?>"><br>
        Email: <input type="email" name="Email" value="<?= $data['Email'] ?>"><br>
        Alamat: <textarea name="Alamat"><?= $data['Alamat'] ?></textarea><br>
        <input type="submit" name="submit" value="Simpan">
    </form>
</body>
</html>