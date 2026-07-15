<?php
include 'koneksi.php';

mysqli_query(
$conn,
"INSERT INTO users VALUES(
NULL,
'$_POST[nama]',
'$_POST[nim]',
'$_POST[email]',
'$_POST[password]'
)"
);

header("location:login_user.php");
?>