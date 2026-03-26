<?php include 'config/db.php'; ?>
<?php $q=mysqli_query($conn,"SELECT * FROM bookings ORDER BY id DESC"); ?>

<!DOCTYPE html>
<html>
<head>
<title>Riwayat Booking</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f6f9">

<div class="container mt-5">

<h3 class="mb-4">📄 Riwayat Booking</h3>

<?php if(isset($_GET['success'])): ?>
<div class="alert alert-success alert-dismissible fade show">
    ✅ Pembayaran berhasil! Booking kamu sudah tersimpan.
</div>
<?php endif; ?>

<div class="card shadow p-3">

<table class="table table-bordered">
<tr>
<th>Nama</th>
<th>Dokter</th>
<th>Tanggal</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php while($d=mysqli_fetch_array($q)){ ?>
<tr>
<td><?=$d['nama_user']?></td>
<td><?=$d['dokter']?></td>
<td><?=$d['tanggal']?></td>
<td>
<span class="badge bg-<?= $d['status']=='Lunas'?'success':'warning' ?>">
<?=$d['status']?>
</span>
</td>
<td>
<a href="konfirmasi.php?id=<?=$d['id']?>" class="btn btn-success btn-sm">Lunas</a>
</td>
</tr>
<?php } ?>

</table>

</div>

</div>

</body>
</html>