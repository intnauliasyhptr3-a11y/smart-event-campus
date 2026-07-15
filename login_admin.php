<!DOCTYPE html>
<html>
<head>
    <title>Login Admin</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<div class="row justify-content-center">

<div class="col-md-5">

<div class="card">

<div class="card-header">
SMART EVENT CAMPUS
</div>

<div class="card-body">

<h3 class="text-center text-primary">
Login Administrator
</h3>

<form method="post" action="cek_login_admin.php">

<input type="text"
name="username"
class="form-control mb-3"
placeholder="Username"
required>

<input type="password"
name="password"
class="form-control mb-3"
placeholder="Password"
required>

<button class="btn btn-primary w-100">
Login
</button>

</form>

<br>

<a href="login_user.php"
class="btn btn-success w-100">
Login Sebagai Mahasiswa
</a>

</div>

</div>

</div>

</div>

</div>

</body>
</html>