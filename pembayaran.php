<?php
include 'config/db.php';

/* AMBIL DATA */
$dokter = $_POST['dokter'] ?? '';
$nama   = $_POST['nama'] ?? '';
$tanggal= $_POST['tanggal'] ?? '';
$jam    = $_POST['jam'] ?? '';
$harga  = $_POST['harga'] ?? 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Pembayaran</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body { background:#f4f6f9; }
.card-box {
    background:white;
    padding:25px;
    border-radius:15px;
    max-width:500px;
    margin:auto;
}
</style>
</head>

<body>

<div class="container mt-5">
<div class="card-box shadow">

<h4 class="mb-3">💳 Pembayaran</h4>

<!-- DETAIL -->
<div class="mb-3">
    <p><b>Nama:</b> <?=$nama?></p>
    <p><b>Dokter:</b> <?=$dokter?></p>
    <p><b>Jadwal:</b> <?=$tanggal?> | <?=$jam?></p>
</div>

<!-- TOTAL -->
<div class="mb-3">
    <h5>Total Bayar:</h5>
    <h3 class="text-success">Rp <?=number_format($harga)?></h3>
</div>

<form method="POST">

<input type="hidden" name="dokter" value="<?=$dokter?>">
<input type="hidden" name="nama" value="<?=$nama?>">
<input type="hidden" name="tanggal" value="<?=$tanggal?>">
<input type="hidden" name="jam" value="<?=$jam?>">
<input type="hidden" name="harga" value="<?=$harga?>">

<label class="mb-2">Pilih Metode Pembayaran</label>

<select name="metode" id="metode" class="form-control mb-3" onchange="showPayment()" required>
<option value="">-- Pilih Metode --</option>
<option value="Transfer Bank">Transfer Bank</option>
<option value="E-Wallet">E-Wallet</option>
<option value="QRIS">QRIS</option>
</select>

<!-- TRANSFER -->
<div id="bankBox" style="display:none;" class="mb-3">
    <p><b>Transfer ke:</b></p>
    <p>Bank BCA - 1234567890</p>
    <p>a.n Sehatama</p>
</div>

<!-- E-WALLET -->
<div id="ewalletBox" style="display:none;" class="mb-3">
    <p><b>E-Wallet:</b></p>
    <p>DANA / OVO / GOPAY</p>
    <p>No: 08123456789</p>
</div>

<!-- QRIS -->
<div id="qrisBox" style="display:none;" class="text-center mb-3">
    <p>Scan QRIS:</p>
    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=SEHATAMA">
</div>

<button name="bayar" class="btn btn-success w-100">Bayar Sekarang</button>

</form>

</div>
</div>

<script>
function showPayment(){
    let metode = document.getElementById('metode').value;

    document.getElementById('bankBox').style.display = 'none';
    document.getElementById('ewalletBox').style.display = 'none';
    document.getElementById('qrisBox').style.display = 'none';

    if(metode === 'Transfer Bank'){
        document.getElementById('bankBox').style.display = 'block';
    } else if(metode === 'E-Wallet'){
        document.getElementById('ewalletBox').style.display = 'block';
    } else if(metode === 'QRIS'){
        document.getElementById('qrisBox').style.display = 'block';
    }
}
</script>

</body>
</html>

<?php
if(isset($_POST['bayar'])){
    $metode = $_POST['metode'];

    mysqli_query($conn,"INSERT INTO bookings VALUES(
    NULL,
    '$_POST[nama]',
    '$_POST[dokter]',
    '$_POST[tanggal]',
    '$_POST[jam]',
    '$metode',
    'Pending',
    NOW()
    )");

    echo "<script>
    alert('Pembayaran berhasil!');
    window.location='riwayat.php?success=1';
    </script>";
}
?>