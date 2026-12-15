
<?php

require '_top.php';

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')
) {

    $id = (int)$_POST['id'];

    $s = $db->prepare("
        SELECT gambar
        FROM produk
        WHERE id = ?
    ");

    $s->bind_param('i', $id);
    $s->execute();

    $r = $s->get_result()->fetch_assoc();

    if ($r) {

        if ($r['gambar']) {
            @unlink('../uploads/' . basename($r['gambar']));
        }

        $d = $db->prepare("
            DELETE FROM produk
            WHERE id = ?
        ");

        $d->bind_param('i', $id);
        $d->execute();
    }
}

header('Location: produk.php');

?>

