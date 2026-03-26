<?php
include 'config/db.php';

$dokter = $_GET['dokter'];

mysqli_query($conn,"DELETE FROM chat WHERE dokter='$dokter'");

header("Location: chat.php?dokter=$dokter");