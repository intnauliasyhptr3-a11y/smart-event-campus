<?php
session_start();

include 'koneksi.php';

$email = $_POST['email'];
$password = $_POST['password'];

$data = mysqli_query(
$conn,
"SELECT * FROM users
WHERE email='$email'
AND password='$password'"
);

if(mysqli_num_rows($data)>0){

$user = mysqli_fetch_array($data);

$_SESSION['id_user'] = $user['id_user'];
$_SESSION['nama'] = $user['nama'];

header("location:dashboard_user.php");

}else{

echo "
<script>
alert('Email atau Password Salah');
window.location='login_user.php';
</script>
";

}
?>