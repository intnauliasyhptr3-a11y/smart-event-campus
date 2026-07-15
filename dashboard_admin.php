<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("location:login_admin.php");
    exit();
}

include 'koneksi.php';

$data = mysqli_query($conn,"SELECT * FROM event");
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container mt-5">

<h1 class="text-center text-primary mb-4">
SMART EVENT CAMPUS - ADMIN
</h1>

<div class="mb-3">

<a href="tambah_event.php" class="btn btn-success">
Tambah Event
</a>

<a href="logout_admin.php" class="btn btn-danger">
Logout
</a>

</div>

<table class="table table-bordered table-hover">

<thead class="table-primary">

<tr>
<th>No</th>
<th>Nama Event</th>
<th>Kategori</th>
<th>Tanggal</th>
<th>Lokasi</th>
<th>Deskripsi</th>
<th width="250">Aksi</th>
</tr>

</thead>

<tbody>

<?php
$no = 1;

while($d = mysqli_fetch_array($data)){
?>

<tr>

<td><?= $no++; ?></td>

<td><?= $d['nama_event']; ?></td>
<td><?= $d['kategori']; ?></td>
<td><?= $d['tanggal']; ?></td>
<td><?= $d['lokasi']; ?></td>
<td><?= $d['deskripsi']; ?></td>

<td>

<a href="edit_event.php?id=<?= $d['id']; ?>"
class="btn btn-warning btn-sm">
Edit
</a>

<a href="hapus_event.php?id=<?= $d['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin ingin menghapus event ini?')">
Hapus
</a>

<a href="peserta_event.php?id=<?= $d['id']; ?>"
class="btn btn-info btn-sm text-white">
Peserta
</a>

</td>

</tr>

<?php
}
?>

</tbody>

</table>

</div>

</body>
</html>