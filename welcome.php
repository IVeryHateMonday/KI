<?php
require_once __DIR__ . "/app/wallet.php";

session_start();
if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION["user"];
$balance = getBalance($user);

?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Вітаю | Currency Exchange App</title>
</head>
<body>
<header>…</header>
<main>
    <h1>Вітаю, <?php echo htmlspecialchars($user); ?>!</h1>
    <p style="text-align:center;">Ви успішно увійшли.</p>
    <div style="text-align:center;">
        <a href="logout.php"><button>Вийти</button></a>
    </div>
</main>
</body>
</html>