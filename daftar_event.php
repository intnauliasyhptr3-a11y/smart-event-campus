<?php
session_start();

include 'koneksi.php';

$id_user = $_SESSION['id_user'];
$id_event = $_GET['id'];

mysqli_query(
$conn,
"INSERT INTO pendaftaran(
id_user,
id_event
)
VALUES(
'$id_user',
'$id_event'
)"
);

echo "
<script>
alert('Pendaftaran Berhasil');
window.location='dashboard_user.php';
</script>
";
?>