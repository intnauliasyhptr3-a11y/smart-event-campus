<!DOCTYPE html>
<html>
<head>
<title>Tambah Event</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<div class="card">

<div class="card-header">
Tambah Event
</div>

<div class="card-body">

<form action="simpan_event.php" method="post">

<input type="text"
name="nama_event"
class="form-control mb-3"
placeholder="Nama Event"
required>

<input type="text"
name="kategori"
class="form-control mb-3"
placeholder="Kategori"
required>

<input type="date"
name="tanggal"
class="form-control mb-3"
required>

<input type="text"
name="lokasi"
class="form-control mb-3"
placeholder="Lokasi"
required>

<textarea
name="deskripsi"
class="form-control mb-3"
placeholder="Deskripsi"
required></textarea>

<button class="btn btn-primary">
Simpan
</button>

<a href="dashboard_admin.php"
class="btn btn-danger">
Kembali
</a>

</form>

</div>

</div>

</div>

</body>
</html>