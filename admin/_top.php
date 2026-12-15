
<?php

require_once __DIR__ . '/../config/koneksi.php';

if (empty($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(16));
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin - Fauzan</title>

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <header class="nav">

        <a class="logo" href="dashboard.php">
            🎣 Admin Fauzan
        </a>

        <button id="menu">
            ☰
        </button>

        <nav id="links">

            <a href="dashboard.php">
                Dashboard
            </a>

            <a href="produk.php">
                Data Produk
            </a>

            <a href="../index.php" target="_blank">
                Lihat Web
            </a>

            <a href="logout.php" class="btn sm">
                Logout
            </a>

        </nav>

    </header>

    <main class="wrap">
