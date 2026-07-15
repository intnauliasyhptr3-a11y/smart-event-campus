<?php
include 'koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM event WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<div class="card">

<div class="card-header">
Edit Event
</div>

<div class="card-body">

<form action="update_event.php" method="post">

<input type="hidden" name="id" value="<?= $d['id']; ?>">

<input type="text"
name="nama_event"
class="form-control mb-3"
value="<?= $d['nama_event']; ?>"
required>

<input type="text"
name="kategori"
class="form-control mb-3"
value="<?= $d['kategori']; ?>"
required>

<input type="date"
name="tanggal"
class="form-control mb-3"
value="<?= $d['tanggal']; ?>"
required>

<input type="text"
name="lokasi"
class="form-control mb-3"
value="<?= $d['lokasi']; ?>"
required>

<textarea
name="deskripsi"
class="form-control mb-3"
required><?= $d['deskripsi']; ?></textarea>

<button class="btn btn-primary">
Update
</button>

<a href="dashboard_admin.php" class="btn btn-danger">
Kembali
</a>

</form>

</div>

</div>

</div>

</body>
</html>