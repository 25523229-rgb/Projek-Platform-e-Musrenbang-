<?php
function halaman_atas(string $judul): void { ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> | E-Musrenbang</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header><strong>E-Musrenbang Umbulharjo</strong>
<nav><a href="./">Daftar usulan</a><a href="usulan_tambah.php">Kirim usulan</a><a href="kelurahan.php">Kelurahan</a></nav></header>
<main>
<h1><?= e($judul) ?></h1>
<?php }
