
<?php

require '../config/koneksi.php';

if (!empty($_SESSION['admin'])) {
    header('Location: dashboard.php');
    exit;
}

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $u = trim($_POST['username'] ?? '');

    $s = $db->prepare("
        SELECT *
        FROM admin
        WHERE username = ?
    ");

    $s->bind_param('s', $u);
    $s->execute();

    $a = $s->get_result()->fetch_assoc();

    if (
        $a &&
        password_verify(
            $_POST['password'] ?? '',
            $a['password']
        )
    ) {

        session_regenerate_id(true);

        $_SESSION['admin'] = $a['username'];

        header('Location: dashboard.php');
        exit;
    }

    $err = 'Username atau password salah.';
}

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login Admin</title>

    <link rel="stylesheet" href="../assets/css/style.css">

</head>

<body class="center">

    <form method="post" class="box">

        <h2>
            🎣 Login Admin
        </h2>

        <?php if ($err): ?>

            <p class="err">
                <?= e($err) ?>
            </p>

        <?php endif; ?>

        <label>
            Username

            <input
                name="username"
                required
            >
        </label>

        <label>
            Password

            <input
                type="password"
                name="password"
                required
            >
        </label>

        <button class="btn">
            Masuk
        </button>

        <a href="../index.php">
            ← Ke website
        </a>

    </form>

</body>

</html>
