<?php
session_start();
include '../config/db.php';
if (!isset($_SESSION['login'])) header('Location: login.php');

if (isset($_POST['tambah'])) {
    $title = $_POST['title'];
    $cat = $_POST['category'];
    $cont = $_POST['content'];

    $img = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/".$img);

    mysqli_query($conn, "INSERT INTO articles VALUES(null,'$title','$cat','$cont','$img',NOW())");
}

if (isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM articles WHERE id='$_GET[hapus]'");
}
?>

<h2>Dashboard</h2>
<a href="logout.php">Logout</a>

<form method="POST" enctype="multipart/form-data">
<input name="title" placeholder="Judul"><br>
<input name="category" placeholder="Kategori"><br>
<textarea name="content"></textarea><br>
<input type="file" name="image"><br>
<button name="tambah">Tambah</button>
</form>

<hr>

<?php
$q = mysqli_query($conn, "SELECT * FROM articles");
while ($d = mysqli_fetch_array($q)) {
    echo $d['title'];
    echo " <a href='?hapus=$d[id]'>Hapus</a><br>";
}
?>