<?php $judul='Produk'; require 'includes/header.php';
$q=trim($_GET['q']??''); $k=$_GET['k']??''; $like="%$q%";
if(in_array($k,KATEGORI)){$s=$db->prepare("SELECT * FROM produk WHERE nama LIKE ? AND kategori=? ORDER BY id DESC");$s->bind_param('ss',$like,$k);}
else{$s=$db->prepare("SELECT * FROM produk WHERE nama LIKE ? ORDER BY id DESC");$s->bind_param('s',$like);}
$s->execute(); $res=$s->get_result(); ?>
<h2>Daftar Produk</h2>
<form class="filter" method="get"><input name="q" placeholder="Cari produk..." value="<?= e($q) ?>"><select name="k"><option value="">Semua kategori</option>
<?php foreach(KATEGORI as $x): ?><option <?= $k===$x?'selected':'' ?>><?= e($x) ?></option><?php endforeach; ?></select><button class="btn">Cari</button></form>
<div class="grid"><?php while($r=$res->fetch_assoc()) include 'includes/kartu.php'; ?></div>
<?php if($res->num_rows===0) echo '<p>Produk tidak ditemukan.</p>'; require 'includes/footer.php'; ?>
