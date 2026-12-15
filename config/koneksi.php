
<?php

session_start();

mysqli_report(MYSQLI_REPORT_OFF);

$db = new mysqli(
    'localhost',
    'root',
    '',
    'fauzan_pancing'
);

if ($db->connect_error) {
    die('Koneksi database gagal. Import database.sql dulu.');
}

$db->set_charset('utf8mb4');

const KATEGORI = [
    'Joran',
    'Reel',
    'Umpan',
    'Kail & Senar',
    'Aksesoris'
];

function e($s) {
    return htmlspecialchars(
        (string)$s,
        ENT_QUOTES,
        'UTF-8'
    );
}

function rupiah($n) {
    return 'Rp ' . number_format(
        (int)$n,
        0,
        ',',
        '.'
    );
}

function gambar($g, $pre = '') {
    return $g
        ? $pre . 'uploads/' . e($g)
        : $pre . 'assets/noimg.svg';
}

?>
