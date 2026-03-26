<?php
$dokter = $_GET['dokter'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Booking</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f6f9">

<div class="container mt-5">

<h4>Booking dengan <?=$dokter?></h4>

<form action="pembayaran.php" method="POST">

<input type="hidden" name="dokter" value="<?=$dokter?>">

<input name="nama" class="form-control mb-2" placeholder="Nama Anda" required>

<label>Tanggal</label>
<input type="date" name="tanggal" class="form-control mb-2" required>
<input type="hidden" name="harga" value="<?=$_GET['harga']?>">
<label>Jam</label>
<select name="jam" class="form-control mb-2">
<option>09:00</option>
<option>10:00</option>
<option>13:00</option>
<option>15:00</option>
</select>

<button class="btn btn-success">Lanjut Pembayaran</button>

</form>

</div>

</body>
</html>