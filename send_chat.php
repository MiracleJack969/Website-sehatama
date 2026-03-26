<?php
include 'config/db.php';

$dokter = $_POST['dokter'];
$pesan  = strtolower(trim($_POST['pesan']));

mysqli_query($conn,"INSERT INTO chat VALUES(NULL,'$dokter','user','$pesan',NOW())");

/* RESPON LEBIH FLEXIBLE */

if(
    strpos($pesan, 'demam') !== false || 
    strpos($pesan, 'panas') !== false
){
    $balasan = "Kemungkinan demam. Sudah berapa hari dan ada gejala lain?";
}

elseif(
    strpos($pesan, 'batuk') !== false
){
    $balasan = "Batuknya kering atau berdahak?";
}

elseif(
    strpos($pesan, 'pusing') !== false || 
    strpos($pesan, 'kepala') !== false
){
    $balasan = "Apakah disertai mual atau kelelahan?";
}

elseif(
    strpos($pesan, 'gatal') !== false || 
    strpos($pesan, 'kulit') !== false
){
    $balasan = "Apakah ada ruam atau alergi sebelumnya?";
}

elseif(
    strpos($pesan, 'perut') !== false
){
    $balasan = "Apakah sakitnya setelah makan atau terus menerus?";
}

else {
    $balasan = "Baik, bisa dijelaskan lebih detail keluhannya?";
}

mysqli_query($conn,"INSERT INTO chat VALUES(NULL,'$dokter','dokter','$balasan',NOW())");