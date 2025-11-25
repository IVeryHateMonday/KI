<?php
session_start();
require_once __DIR__ . "/app/wallet.php";

$user = isset($_SESSION["user"]) ? $_SESSION["user"] : "Гість";

$apiKey = "4eb07330690fbfbf1941d67c";
$url = "https://v6.exchangerate-api.com/v6/$apiKey/latest/USD";

$response = file_get_contents($url);
$data = json_decode($response, true);

$rates = [];
if ($data && $data["result"] === "success") {
    $rates = $data["conversion_rates"];
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Курси валют | Currency Exchange App</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <div class="logo"><span>₴</span> CurrencyApp</div>
    <nav>
        <a href="index.php">Головна</a>
        <a href="wallet.php">Гаманець</a>
        <a href="rates.php">Курси валют</a>
        <a href="logout.php">Вийти</a>
    </nav>
    <div class="user-info">👤 <?php echo htmlspecialchars($user); ?></div>
</header>
<main>
    <h1>Курси валют (базова валюта: USD)</h1>
    <?php if (!empty($rates)): ?>
        <table style="width:100%; border-collapse:collapse; text-align:center;">
            <thead>
            <tr style="background:#004080; color:white;">
                <th>Валюта</th>
                <th>Курс</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach (["UAH","EUR","GBP","PLN","JPY"] as $currency): ?>
                <tr>
                    <td><?php echo $currency; ?></td>
                    <td><?php echo $rates[$currency]; ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p class="error">Не вдалося отримати дані з API.</p>
    <?php endif; ?>
</main>
</body>
</html>