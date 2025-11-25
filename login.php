<?php
session_start();
$user = isset($_SESSION["user"]) ? $_SESSION["user"] : "Гість";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $file = fopen("users.txt", "r");
    $success = false;

    while (($line = fgets($file)) !== false) {
        list($storedUser, $storedHash) = explode(":", trim($line));
        if ($storedUser === $username && password_verify($password, $storedHash)) {
            $success = true;
            break;
        }
    }
    fclose($file);

    if ($success) {
        $_SESSION["user"] = $username;
        header("Location: index.php");
        exit;
    } else {
        $error = "Невірний логін або пароль.";
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вхід | Currency Exchange App</title>
    <link rel="stylesheet" href="css/style.css">

</head>
<body>
<header>
    <div class="logo"><span>₴</span> CurrencyApp</div>
    <nav>
        <a href="index.php">Головна</a>
        <a href="register.php">Реєстрація</a>
    </nav>
    <div class="user-info">👤 <?php echo htmlspecialchars($user); ?></div>
</header>
<main>
    <h1>Вхід</h1>
    <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST">
        <label>Логін:<input type="text" name="username"></label>
        <label>Пароль:<input type="password" name="password"></label>
        <button type="submit">Увійти</button>
    </form>
</main>
</body>
</html>