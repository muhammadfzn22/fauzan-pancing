
<?php

require '_top.php';

$id = (int)($_GET['id'] ?? 0);

$p = [
    'nama' => '',
    'kategori' => 'Joran',
    'harga' => '',
    'stok' => 0,
    'deskripsi' => '',
    'gambar' => ''
];

if ($id) {

    $s = $db->prepare("SELECT * FROM produk WHERE id = ?");

    $s->bind_param('i', $id);
    $s->execute();

    $p = $s->get_result()->fetch_assoc();

    if (!$p) {
        header('Location: produk.php');
        exit;
    }
}

$err = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
        die('Token tidak valid');
    }

    $nama = trim($_POST['nama'] ?? '');
    $kat = $_POST['kategori'] ?? '';
    $harga = (int)($_POST['harga'] ?? 0);
    $stok = (int)($_POST['stok'] ?? 0);
    $des = trim($_POST['deskripsi'] ?? '');
    $gbr = $p['gambar'];

    $p = array_merge($p, [
        'nama' => $nama,
        'kategori' => $kat,
        'harga' => $harga,
        'stok' => $stok,
        'deskripsi' => $des
    ]);

    if ($nama === '' || strlen($nama) > 100) {
        $err[] = 'Nama wajib diisi (maks 100 karakter).';
    }

    if (!in_array($kat, KATEGORI)) {
        $err[] = 'Kategori tidak valid.';
    }

    if ($harga < 1) {
        $err[] = 'Harga harus lebih dari 0.';
    }

    if ($stok < 0) {
        $err[] = 'Stok tidak boleh negatif.';
    }

    $ext = null;
    $f = $_FILES['gambar'] ?? null;

    if ($f && $f['name'] !== '') {

        $ext = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp'
        ][@mime_content_type($f['tmp_name'])] ?? null;

        if (
            $f['error'] !== 0 ||
            !$ext ||
            $f['size'] > 2097152
        ) {
            $err[] = 'Gambar harus JPG/PNG/WEBP, maksimal 2 MB.';
        }
    }

    if (!$err) {

        if ($ext) {

            $baru = bin2hex(random_bytes(8)) . ".$ext";

            move_uploaded_file(
                $f['tmp_name'],
                '../uploads/' . $baru
            );

            if ($gbr) {
                @unlink('../uploads/' . basename($gbr));
            }

            $gbr = $baru;
        }

        if ($id) {

            $s = $db->prepare("
                UPDATE produk
                SET nama = ?,
                    kategori = ?,
                    harga = ?,
                    stok = ?,
                    deskripsi = ?,
                    gambar = ?
                WHERE id = ?
            ");

            $s->bind_param(
                'ssiissi',
                $nama,
                $kat,
                $harga,
                $stok,
                $des,
                $gbr,
                $id
            );

        } else {

            $s = $db->prepare("
                INSERT INTO produk
                (nama, kategori, harga, stok, deskripsi, gambar)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            $s->bind_param(
                'ssiiss',
                $nama,
                $kat,
                $harga,
                $stok,
                $des,
                $gbr
            );
        }

        $s->execute();

        header('Location: produk.php');
        exit;
    }
}

?>

<h2>
    <?= $id ? 'Edit' : 'Tambah' ?> Produk
</h2>

<?php foreach ($err as $x): ?>

    <p class="err">
        <?= e($x) ?>
    </p>

<?php endforeach; ?>

<form
    method="post"
    enctype="multipart/form-data"
    class="box wide"
>

    <input
        type="hidden"
        name="csrf"
        value="<?= $_SESSION['csrf'] ?>"
    >

    <label>
        Nama Produk

        <input
            name="nama"
            maxlength="100"
            required
            value="<?= e($p['nama']) ?>"
        >
    </label>

    <label>
        Kategori

        <select name="kategori">

            <?php foreach (KATEGORI as $x): ?>

                <option <?= $p['kategori'] === $x ? 'selected' : '' ?>>
                    <?= e($x) ?>
                </option>

            <?php endforeach; ?>

        </select>
    </label>

    <label>
        Harga (Rp)

        <input
            type="number"
            name="harga"
            min="1"
            required
            value="<?= e($p['harga']) ?>"
        >
    </label>

    <label>
        Stok

        <input
            type="number"
            name="stok"
            min="0"
            required
            value="<?= e($p['stok']) ?>"
        >
    </label>

    <label>
        Deskripsi

        <textarea
            name="deskripsi"
            rows="4"
        ><?= e($p['deskripsi']) ?></textarea>
    </label>

    <label>
        Gambar (JPG/PNG/WEBP, maks 2 MB)

        <input
            type="file"
            name="gambar"
            id="gambar"
            accept="image/*"
        >
    </label>

    <img
        id="preview"
        class="prev"
        src="<?= gambar($p['gambar'], '../') ?>"
        alt="Preview"
    >

    <button class="btn">
        Simpan
    </button>

    <a href="produk.php">
        Batal
    </a>

</form>

<?php

require '_bottom.php';

?>
