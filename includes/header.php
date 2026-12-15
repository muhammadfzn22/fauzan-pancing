
<?php

require_once __DIR__ . '/../config/koneksi.php';

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>
        <?= e($judul ?? 'Toko Pancing') ?> - Toko Pancing Fauzan
    </title>

    <link
        rel="stylesheet"
        href="assets/css/style.css"
    >

</head>

<body>

    <header class="nav">

        <a class="logo" href="index.php">
            🎣 Fauzan
        </a>

        <button id="menu" aria-label="Menu">
            ☰
        </button>

        <nav id="links">

            <a href="index.php">
                Home
            </a>

            <a href="produk.php">
                Produk
            </a>

            <a href="tentang.php">
                Tentang
            </a>

            <a href="admin/login.php" class="btn sm">
                Admin
            </a>

        </nav>

    </header>

    <main class="wrap">
>
