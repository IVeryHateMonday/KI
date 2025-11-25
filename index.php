<?php
session_start();
require_once __DIR__ . "/app/wallet.php";

$user = isset($_SESSION["user"]) ? $_SESSION["user"] : "Гість";

if ($user !== "Гість") {
    createWallet($user);
    $wallet = getWallet($user);
} else {
    $wallet = null;
}

// Конвертація через API
if ($_SERVER["REQUEST_METHOD"] == "POST" && $user !== "Гість") {
    $amount = floatval($_POST["amount"]);
    $from = $_POST["from"];
    $to = $_POST["to"];

    // API (ExchangeRate-API приклад)
    $apiKey = "YOUR_API_KEY"; // заміни на свій ключ
    $url = "https://v6.exchangerate-api.com/v6/$apiKey/latest/$from";
    $response = file_get_contents($url);
    $data = json_decode($response, true);

    if ($data && $data["result"] === "success") {
        $rate = $data["conversion_rates"][$to];
        $converted = $amount * $rate;

        // додаємо у гаманець
        $wallet = updateWallet($user, $to, $converted);
        $message = "Додано $converted $to у ваш гаманець.";
    } else {
        $message = "Не вдалося отримати курс валют.";
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Currency Exchange App</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <div class="logo"><span>₴</span> CurrencyApp</div>
    <nav>
        <a href="index.php">Головна</a>
        <a href="rates.php">Курси валют</a>
        <a href="wallet.php">Гаманець</a>
        <a href="#">Контакти</a>
    </nav>
    <div class="user-info">
        👤 <?php echo htmlspecialchars($user); ?>
        <?php if ($user !== "Гість"): ?>
            <a href="logout.php" style="margin-left:15px; color:white; text-decoration:none;">
                <button style="background:#c00; border:none; padding:5px 10px; border-radius:5px; color:white; cursor:pointer;">
                    Вийти
                </button>
            </a>
        <?php endif; ?>
    </div>
</header>
<main>
    <h1>Конвертер валют</h1>
    <?php if (!empty($message)) echo "<p class='success' style='text-align:center;'>$message</p>"; ?>
    <form method="POST">
        <label>Сума:
            <input type="number" name="amount" placeholder="Введіть суму" required>
        </label>
        <label>З:
            <select name="from">
                <option value="USD">USD</option>
                <option value="EUR">EUR</option>
                <option value="UAH">UAH</option>
            </select>
        </label>
        <label>В:
            <select name="to">
                <option value="UAH">UAH</option>
                <option value="USD">USD</option>
                <option value="EUR">EUR</option>
            </select>
        </label>
        <button type="submit">Конвертувати</button>
    </form>

    <?php if ($wallet !== null): ?>
        <hr>
        <h2 style="text-align:center;">Ваш гаманець</h2>
        <table style="margin:auto; border-collapse:collapse;">
            <tr><th>Валюта</th><th>Баланс</th></tr>
            <?php foreach ($wallet as $cur => $val): ?>
                <tr><td><?php echo $cur; ?></td><td><?php echo $val; ?></td></tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>
</main>
</body>
</html>