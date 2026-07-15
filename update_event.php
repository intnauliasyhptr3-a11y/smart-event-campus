<?php
include 'koneksi.php';

mysqli_query(
$conn,
"UPDATE event SET
nama_event='$_POST[nama_event]',
kategori='$_POST[kategori]',
tanggal='$_POST[tanggal]',
lokasi='$_POST[lokasi]',
deskripsi='$_POST[deskripsi]'
WHERE id='$_POST[id]'"
);

header("location:dashboard_admin.php");
?>