<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Konsultasi - Sehatama</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #f5f7fa;
}

.category-card {
    text-align: center;
    padding: 20px;
    border-radius: 15px;
    background: white;
    transition: 0.3s;
    cursor: pointer;
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.category-icon {
    font-size: 30px;
}

</style>
</head>

<body>

<div class="container mt-5">

<h3 class="mb-4">Cari Dokter atau Spesialisasi</h3>

<div class="row">

<?php
$kategori = [
    "Umum" => "🩺",
    "Anak" => "👶",
    "Kulit" => "🧴",
    "Jantung" => "❤️",
    "Gizi" => "🥗",
    "Psikolog" => "🧠"
];

foreach($kategori as $k => $icon):
?>

<div class="col-md-2 col-6 mb-3">
<a href="dokter.php?kategori=<?=$k?>" style="text-decoration:none; color:black;">
<div class="category-card">
<div class="category-icon"><?=$icon?></div>
<p><?=$k?></p>
</div>
</a>
</div>

<?php endforeach; ?>

</div>

</div>

</body>
</html>