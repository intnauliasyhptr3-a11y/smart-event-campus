<?php
session_start();

include 'koneksi.php';

$username=$_POST['username'];
$password=$_POST['password'];

$data=mysqli_query(
$conn,
"SELECT * FROM admin
WHERE username='$username'
AND password='$password'"
);

if(mysqli_num_rows($data)>0){

$_SESSION['admin']="login";

header("location:dashboard_admin.php");

}else{

echo "
<script>
alert('Username atau password salah');
window.location='login_admin.php';
</script>
";

}
?>