<?php
include 'koneksi.php';

$id = $_GET['id'];

$delete = mysqli_query($conn, "DELETE FROM alumni WHERE id_Alumni = '$id'");

if ($delete) {
    header("Location: index.php");
} else {
    echo "Gagal menghapus data.";
}
?>