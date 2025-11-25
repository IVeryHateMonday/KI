<?php
require_once __DIR__ . "/app/wallet.php";

session_start();
$user = isset($_SESSION["user"]) ? $_SESSION["user"] : "Гість";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    if ($username && $password) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $file = fopen("users.txt", "a");
        fwrite($file, $username . ":" . $hashedPassword . "\n");
        fclose($file);
        createWallet($username);

        $success = "Реєстрація успішна! <a href='login.php'>Увійти</a>";
    } else {
        $error = "Заповніть усі поля.";
    }
}

?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Реєстрація | Currency Exchange App</title>
    <style>/* той самий CSS як у login.php */</style>
</head>
<body>
<header>…</header>
<main>
    <h1>Реєстрація</h1>
    <?php if (!empty($success)) echo "<p style='color:green;text-align:center;'>$success</p>"; ?>
    <?php if (!empty($error)) echo "<p style='color:red;text-align:center;'>$error</p>"; ?>
    <form method="POST">
        <label>Логін:<input type="text" name="username"></label>
        <label>Пароль:<input type="password" name="password"></label>
        <button type="submit">Зареєструватися</button>
    </form>
</main>
</body>
</html>