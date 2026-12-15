
<?php

$judul = 'Detail Produk';

require 'includes/header.php';

$id = (int)($_GET['id'] ?? 0);

$s = $db->prepare("
    SELECT *
    FROM produk
    WHERE id = ?
");

$s->bind_param('i', $id);
$s->execute();

$r = $s->get_result()->fetch_assoc();

if (!$r) {

    echo '
        <p>
            Produk tidak ditemukan.
            <a href="produk.php">Kembali</a>
        </p>
    ';

    require 'includes/footer.php';

    exit;
}

?>

<div class="detail">

    <img
        src="<?= gambar($r['gambar']) ?>"
        alt="<?= e($r['nama']) ?>"
    >

    <div>

        <small>
            <?= e($r['kategori']) ?>
        </small>

        <h1>
            <?= e($r['nama']) ?>
        </h1>

        <h2>
            <?= rupiah($r['harga']) ?>
        </h2>

        <p>
            Stok: <?= (int)$r['stok'] ?>
        </p>

        <p>
            <?= nl2br(e($r['deskripsi'])) ?>
        </p>

        <a class="btn" href="produk.php">
            ← Kembali
        </a>

    </div>

</div>

<?php

require 'includes/footer.php';

?>
