<?php
session_start();
require_once __DIR__ . "/app/wallet.php";

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION["user"];
createWallet($user);
$wallet = getWallet($user);
$transactions = getTransactions($user);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $amount = intval($_POST["amount"]);
    $currency = $_POST["currency"];
    if ($_POST["action"] === "deposit" && $amount > 0) {
        $wallet = updateWallet($user, $currency, $amount);
    } elseif ($_POST["action"] === "withdraw" && $amount > 0) {
        $result = withdrawWallet($user, $currency, $amount);
        if ($result === false) {
            $error = "Недостатньо коштів у $currency!";
        } else {
            $wallet = $result;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Гаманець | Currency Exchange App</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .modal {
            display:none;
            position:fixed;
            top:0; left:0;
            width:100%; height:100%;
            background:rgba(0,0,0,0.5);
            justify-content:center;
            align-items:center;
        }
        .modal-content {
            background:white;
            padding:20px;
            border-radius:8px;
            width:300px;
            text-align:center;
        }
        .close {
            float:right;
            cursor:pointer;
            color:red;
        }
    </style>
</head>
<body>
<header>
    <div class="logo"><span>₴</span> CurrencyApp</div>
    <nav>
        <a href="index.php">Головна</a>
        <a href="wallet.php">Гаманець</a>
        <a href="logout.php">Вийти</a>
    </nav>
    <div class="user-info">👤 <?php echo htmlspecialchars($user); ?></div>
</header>
<main>
    <h2>Ваш гаманець</h2>
    <table>
        <tr><th>Валюта</th><th>Баланс</th></tr>
        <?php foreach ($wallet as $currency => $amount): ?>
            <tr>
                <td><?php echo $currency; ?></td>
                <td><?php echo $amount; ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
        <label>Сума:
            <input type="number" name="amount" min="1" required>
        </label>
        <label>Валюта:
            <select name="currency">
                <option value="UAH">UAH</option>
                <option value="USD">USD</option>
                <option value="EUR">EUR</option>
            </select>
        </label>
        <div style="display:flex; gap:10px; margin-top:10px;">
            <button type="button" onclick="openModal()">Поповнити</button>
            <button type="submit" name="action" value="withdraw">Зняти</button>
        </div>
    </form>

    <!-- Модальне вікно -->
    <div class="modal" id="depositModal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">×</span>
            <h3>Поповнення</h3>
            <p>Зробіть переказ на картку:</p>
            <p><strong>5375 4112 3456 7890</strong></p>
            <p>Після підтвердження натисніть кнопку нижче:</p>
            <button type="submit" form="depositForm" name="action" value="deposit">Підтвердити поповнення</button>
        </div>
    </div>

    <!-- прихована форма для підтвердження -->
    <form id="depositForm" method="POST" style="display:none;">
        <input type="hidden" name="amount" value="0"> <!-- можна динамічно -->
        <input type="hidden" name="currency" value="UAH">
    </form>

    <hr>
    <h2>Історія транзакцій</h2>
    <table>
        <tr><th>Дата</th><th>Тип</th><th>Валюта</th><th>Сума</th><th>Статус</th></tr>
        <?php foreach ($transactions as $tx): ?>
            <?php if ($tx["status"] === "підтверджено"): ?>
                <tr>
                    <td><?php echo $tx["date"]; ?></td>
                    <td><?php echo $tx["type"]; ?></td>
                    <td><?php echo $tx["currency"]; ?></td>
                    <td><?php echo $tx["amount"]; ?></td>
                    <td><?php echo $tx["status"]; ?></td>
                </tr>
            <?php endif; ?>
        <?php endforeach; ?>
    </table>
</main>
<script>
    function openModal() {
        document.getElementById("depositModal").style.display = "flex";
    }
    function closeModal() {
        document.getElementById("depositModal").style.display = "none";
    }
</script>
</body>
</html>