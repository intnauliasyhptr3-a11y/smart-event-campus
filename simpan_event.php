<?php
include 'koneksi.php';

mysqli_query(
$conn,
"INSERT INTO event
VALUES(
NULL,
'$_POST[nama_event]',
'$_POST[kategori]',
'$_POST[tanggal]',
'$_POST[lokasi]',
'$_POST[deskripsi]'
)"
);

header("location:dashboard_admin.php");
?>