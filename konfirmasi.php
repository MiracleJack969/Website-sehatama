<?php
include 'config/db.php';
$id=$_GET['id'];
mysqli_query($conn,"UPDATE bookings SET status='Lunas' WHERE id='$id'");
header('Location: riwayat.php');
