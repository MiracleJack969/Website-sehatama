<?php include 'config/db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Sehatama</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
<div class="container">
<a class="navbar-brand">Sehatama</a>
<a href="admin/login.php" class="btn btn-warning">Login Admin</a>
</div>
</nav>

<div class="hero">
<h1>Website Kesehatan Profesional</h1>
<p>Informasi terpercaya & modern</p>
</div>

<div class="container mt-5">
<div class="row">

<?php
$q = mysqli_query($conn, "SELECT * FROM articles ORDER BY id DESC");
while ($d = mysqli_fetch_array($q)) {
?>
<div class="col-md-4 mb-4">
<div class="card shadow">
<img src="uploads/<?php echo $d['image']; ?>" class="card-img-top">
<div class="card-body">
<h5><?php echo $d['title']; ?></h5>
<p><?php echo substr($d['content'],0,100); ?>...</p>
<a href="detail.php?id=<?php echo $d['id']; ?>" class="btn btn-primary">Baca</a>
</div>
</div>
</div>
<?php } ?>

</div>
</div>

</body>
</html>