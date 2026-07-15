<?php
session_start();

include 'koneksi.php';

$id_user = $_SESSION['id_user'];

$data = mysqli_query(
$conn,
"SELECT *
FROM pendaftaran
JOIN event
ON pendaftaran.id_event = event.id
WHERE pendaftaran.id_user='$id_user'"
);
?>

<!DOCTYPE html>
<html>
<head>

<title>Event Saya</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h2 class="text-center text-primary mb-4">
Event Yang Saya Ikuti
</h2>

<table class="table table-bordered">

<tr>
<th>No</th>
<th>Nama Event</th>
<th>Kategori</th>
<th>Tanggal</th>
<th>Lokasi</th>
</tr>

<?php
$no=1;

while($d=mysqli_fetch_array($data)){
?>

<tr>

<td><?= $no++; ?></td>
<td><?= $d['nama_event']; ?></td>
<td><?= $d['kategori']; ?></td>
<td><?= $d['tanggal']; ?></td>
<td><?= $d['lokasi']; ?></td>

</tr>

<?php } ?>

</table>

<a href="dashboard_user.php"
class="btn btn-primary">
Kembali
</a>

</div>

</body>
</html>