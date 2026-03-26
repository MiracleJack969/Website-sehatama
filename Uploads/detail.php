<?php
include 'config/db.php';
$id = $_GET['id'];
$d = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM articles WHERE id='$id'"));
?>
<!DOCTYPE html>
<html>
<head>
<title>Detail</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
<h2><?php echo $d['title']; ?></h2>
<img src="uploads/<?php echo $d['image']; ?>" class="img-fluid">
<p><?php echo $d['content']; ?></p>
</div>
</body>
</html>