<?php
include 'koneksi.php';

$id_event = $_GET['id'];

$event = mysqli_query($conn,
"SELECT * FROM event WHERE id='$id_event'");

$e = mysqli_fetch_array($event);

$data = mysqli_query($conn,
"SELECT users.nama,
users.nim,
users.email
FROM pendaftaran
JOIN users ON pendaftaran.id_user = users.id_user
WHERE pendaftaran.id_event='$id_event'");
?>

<!DOCTYPE html>
<html>
<head>

<title>Peserta Event</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container mt-5">

<h2 class="text-primary mb-4">
Daftar Peserta Event
</h2>

<h4 class="mb-4">
<?= $e['nama_event']; ?>
</h4>

<table class="table table-bordered">

<thead class="table-primary">

<tr>
<th>No</th>
<th>Nama</th>
<th>NIM</th>
<th>Email</th>
</tr>

</thead>

<tbody>

<?php
$no=1;

while($d=mysqli_fetch_array($data)){
?>

<tr>

<td><?= $no++; ?></td>
<td><?= $d['nama']; ?></td>
<td><?= $d['nim']; ?></td>
<td><?= $d['email']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

<a href="dashboard_admin.php"
class="btn btn-primary">
Kembali
</a>

</div>

</body>
</html>