<?php 
    $judul='Home'; require 'includes/header.php';
    $res=$db->query("SELECT * FROM produk ORDER BY id DESC LIMIT 4");
?>
<section class="hero"> 
    <h1>Toko Pancing Fauzan</h1>
    <p>Joran, reel, umpan, dan perlengkapan mancing lengkap.</p>
    <a class="btn" href="produk.php">Lihat Produk</a></section>
<h2>Produk Terbaru</h2>
<div class="grid">
    <?php 
    while($r=$res->fetch_assoc()) include 'includes/kartu.php'; ?></div>
<?php require 'includes/footer.php'; ?>
