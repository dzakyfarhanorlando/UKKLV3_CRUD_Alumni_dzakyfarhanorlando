<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Tambah Data Alumni</h2>

<form method="post">
<input type="text" name="Nama_Lengkap" placeholder="Nama Lengkap" required>
<input type="number" name="Tahun_Lulus" placeholder="Tahun Lulus" required>
<input type="text" name="Jurusan" placeholder="Jurusan" required>
<input type="text" name="Pekerjaan_Saat_Ini" placeholder="Pekerjaan Saat Ini" required>
<input type="text" name="Nomor_Telepon" placeholder="Nomor Telepon" required>
<input type="email" name="Email" placeholder="Email" required>
<textarea name="Alamat" placeholder="Alamat" required></textarea>
<button type="submit" name="submit">Simpan</button>
</form>

<?php
if (isset($_POST['submit'])) {

    $sql = "INSERT INTO alumni 
    (Nama_Lengkap, Tahun_Lulus, Jurusan, Pekerjaan_Saat_Ini, Nomor_Telepon, Email, Alamat)
    VALUES 
    ('$_POST[Nama_Lengkap]',
     '$_POST[Tahun_Lulus]',
     '$_POST[Jurusan]',
     '$_POST[Pekerjaan_Saat_Ini]',
     '$_POST[Nomor_Telepon]',
     '$_POST[Email]',
     '$_POST[Alamat]')";

    mysqli_query($conn, $sql);

    echo "<p>Data berhasil disimpan! <a href='index.php'>Kembali</a></p>";
}
?>

</body>
</html>
