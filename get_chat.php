<?php
include 'config/db.php';

$dokter = $_GET['dokter'];

$q = mysqli_query($conn,"SELECT * FROM chat WHERE dokter='$dokter' ORDER BY id ASC");

while($d = mysqli_fetch_array($q)){
    if($d['pengirim']=='user'){
        echo "<div class='msg user'>".$d['pesan']."</div>";
    } else {
        echo "<div class='msg dokter'>".$d['pesan']."</div>";
    }
}