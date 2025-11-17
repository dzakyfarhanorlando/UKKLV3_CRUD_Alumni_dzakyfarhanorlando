<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Alumni</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <h2>Data Alumni SMK TELKOM LAMPUNG</h2>
    <a href="tambah.php">+ Tambah Data</a>

    <table>
        <tr>
            <th>ID Alumni</th>
            <th>Nama Lengkap</th>
            <th>Tahun Lulus</th>
            <th>Jurusan</th>
            <th>Pekerjaan Saat Ini</th>
            <th>Nomor Telepon</th>
            <th>Email</th>
            <th>Alamat</th>
            <th>Ubah</th>
        </tr>

        <?php
        $result = mysqli_query($conn, "SELECT * FROM alumni");
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>{$row['id_Alumni']}</td>
                    <td>{$row['Nama_Lengkap']}</td>
                    <td>{$row['Tahun_Lulus']}</td>
                    <td>{$row['Jurusan']}</td>
                    <td>{$row['Pekerjaan_Saat_Ini']}</td>
                    <td>{$row['Nomor_Telepon']}</td>
                    <td>{$row['Email']}</td>
                    <td>{$row['Alamat']}</td>
                    <td>
                        <a href='edit.php?id={$row['id_Alumni']}'>Edit</a> |
                        <a href='hapus.php?id={$row['id_Alumni']}' onclick=\"return confirm('Yakin ingin hapus?')\">Hapus</a>
                    </td>
                </tr>";
        }
        ?>
    </table>

</body>
</html>
