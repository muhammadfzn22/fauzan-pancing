
<?php

require '_top.php';

$t = $db->query("
    SELECT
        COUNT(*) n,
        COALESCE(SUM(stok), 0) s
    FROM produk
")->fetch_assoc();

?>

<h2>Dashboard</h2>

<p>
    Halo, <?= e($_SESSION['admin']) ?>!
</p>

<div class="stats">

    <div>
        <b><?= (int)$t['n'] ?></b>
        Jenis Produk
    </div>

    <div>
        <b><?= (int)$t['s'] ?></b>
        Total Stok
    </div>

</div>

<a class="btn" href="form.php">
    + Tambah Produk
</a>

<a class="btn alt" href="produk.php">
    Kelola Produk
</a>

<?php

require '_bottom.php';

?>
