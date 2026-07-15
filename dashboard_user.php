<?php
session_start();

include 'koneksi.php';

$data = mysqli_query($conn,"SELECT * FROM event");
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard User</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h1 class="text-center text-primary mb-4">
SMART EVENT CAMPUS
</h1>

<h5 class="text-center mb-4">
Selamat datang <?= $_SESSION['nama']; ?>
</h5>

<a href="event_saya.php" class="btn btn-success mb-3">
Event Saya
</a>

<a href="logout_user.php" class="btn btn-danger mb-3">
Logout
</a>

<div class="row">

<?php while($d=mysqli_fetch_array($data)){ ?>

<div class="col-md-4">

<div class="card mb-4">

<div class="card-body">

<h4><?= $d['nama_event']; ?></h4>

<p>
Kategori : <?= $d['kategori']; ?><br>
Tanggal : <?= $d['tanggal']; ?><br>
Lokasi : <?= $d['lokasi']; ?>
</p>

<p><?= $d['deskripsi']; ?></p>

<a href="daftar_event.php?id=<?= $d['id']; ?>"
class="btn btn-primary w-100">
Daftar Event
</a>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>