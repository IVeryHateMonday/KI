<?php
function getWalletFile($username) {
    return __DIR__ . "/../wallets/" . $username . ".json";
}

function getTransactionsFile($username) {
    return __DIR__ . "/../wallets/" . $username . "_transactions.json";
}

function createWallet($username) {
    $walletFile = getWalletFile($username);
    if (!file_exists($walletFile)) {
        $wallet = ["UAH" => 0, "USD" => 0, "EUR" => 0];
        file_put_contents($walletFile, json_encode($wallet));
    }
    $txFile = getTransactionsFile($username);
    if (!file_exists($txFile)) {
        file_put_contents($txFile, json_encode([]));
    }
}

function getWallet($username) {
    $walletFile = getWalletFile($username);
    if (file_exists($walletFile)) {
        return json_decode(file_get_contents($walletFile), true);
    }
    return ["UAH" => 0, "USD" => 0, "EUR" => 0];
}

function updateWallet($username, $currency, $amount) {
    $wallet = getWallet($username);
    if (!isset($wallet[$currency])) {
        $wallet[$currency] = 0;
    }
    $wallet[$currency] += $amount;
    file_put_contents(getWalletFile($username), json_encode($wallet));

    // додаємо транзакцію
    $transactions = getTransactions($username);
    $transactions[] = [
        "type" => "deposit",
        "currency" => $currency,
        "amount" => $amount,
        "status" => "підтверджено",
        "date" => date("Y-m-d H:i:s")
    ];
    file_put_contents(getTransactionsFile($username), json_encode($transactions));

    return $wallet;
}

function withdrawWallet($username, $currency, $amount) {
    $wallet = getWallet($username);
    if (!isset($wallet[$currency])) {
        return false;
    }
    if ($wallet[$currency] >= $amount) {
        $wallet[$currency] -= $amount;
        file_put_contents(getWalletFile($username), json_encode($wallet));

        $transactions = getTransactions($username);
        $transactions[] = [
            "type" => "withdraw",
            "currency" => $currency,
            "amount" => $amount,
            "status" => "підтверджено",
            "date" => date("Y-m-d H:i:s")
        ];
        file_put_contents(getTransactionsFile($username), json_encode($transactions));

        return $wallet;
    }
    return false;
}

function getTransactions($username) {
    $txFile = getTransactionsFile($username);
    if (file_exists($txFile)) {
        return json_decode(file_get_contents($txFile), true);
    }
    return [];
}