
<?php

require '_top.php';

$res = $db->query("
    SELECT *
    FROM produk
    ORDER BY id DESC
");

?>

<h2>
    Data Produk
</h2>

<a class="btn" href="form.php">
    + Tambah Produk
</a>

<div class="scroll">

    <table>

        <tr>
            <th>Gambar</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php while ($r = $res->fetch_assoc()): ?>

            <tr>

                <td>
                    <img
                        class="th"
                        src="<?= gambar($r['gambar'], '../') ?>"
                        alt=""
                    >
                </td>

                <td>
                    <?= e($r['nama']) ?>
                </td>

                <td>
                    <?= e($r['kategori']) ?>
                </td>

                <td>
                    <?= rupiah($r['harga']) ?>
                </td>

                <td>
                    <?= (int)$r['stok'] ?>
                </td>

                <td>

                    <a
                        class="btn sm"
                        href="form.php?id=<?= (int)$r['id'] ?>"
                    >
                        Edit
                    </a>

                    <form
                        method="post"
                        action="hapus.php"
                        class="inl"
                        data-confirm="Hapus produk ini?"
                    >

                        <input
                            type="hidden"
                            name="id"
                            value="<?= (int)$r['id'] ?>"
                        >

                        <input
                            type="hidden"
                            name="csrf"
                            value="<?= $_SESSION['csrf'] ?>"
                        >

                        <button class="btn sm danger">
                            Hapus
                        </button>

                    </form>

                </td>

            </tr>

        <?php endwhile; ?>

    </table>

</div>

<?php

require '_bottom.php';

?>
