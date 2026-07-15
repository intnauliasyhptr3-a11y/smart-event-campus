<!DOCTYPE html>
<html>
<head>
<title>Register User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<div class="card">

<div class="card-header">
Registrasi Mahasiswa
</div>

<div class="card-body">

<form action="simpan_user.php" method="post">

<input type="text"
name="nama"
class="form-control mb-3"
placeholder="Nama Lengkap"
required>

<input type="text"
name="nim"
class="form-control mb-3"
placeholder="NIM"
required>

<input type="email"
name="email"
class="form-control mb-3"
placeholder="Email"
required>

<input type="password"
name="password"
class="form-control mb-3"
placeholder="Password"
required>

<button class="btn btn-primary w-100">
Daftar
</button>

</form>

<br>

<a href="login_user.php"
class="btn btn-success w-100">
Sudah punya akun? Login
</a>

</div>

</div>

</div>

</body>
</html>