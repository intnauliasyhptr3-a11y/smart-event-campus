<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query(
$conn,
"DELETE FROM event WHERE id='$id'"
);

header("location:dashboard_admin.php");
?>