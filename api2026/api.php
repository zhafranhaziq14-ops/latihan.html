<?php
$context = stream_context_create([
    "http" => [
        "method" => "GET",
        "header" => "Accept: application/vnd.BNM.API.v1+json\r\n"
    ]
]);

$json = @file_get_contents('https://api.bnm.gov.my/public/exchange-rate', false, $context);

$currencies = ['USD', 'SGD', 'THB'];
$rates = [];

if ($json !== false) {
    $data = json_decode($json, true);

    if (isset($data['data'])) {
        foreach ($data['data'] as $item) {
            if (in_array($item['currency_code'], $currencies)) {
                $rates[$item['currency_code']] = $item['rate'];
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Exchange Rate Dashboard</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background: #f9f9f9;
        margin: 30px;
    }
    .dashboard {
        display: flex;
        gap: 20px;
        justify-content: center;
    }
    .box {
        background: white;
        border-radius: 15px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        padding: 20px;
        width: 250px;
        text-align: center;
        transition: transform 0.2s ease;
    }
    .box:hover {
        transform: translateY(-5px);
    }
    .box h2 {
        margin-bottom: 10px;
        color: #333;
    }
    .rate-label {
        font-weight: bold;
        color: #555;
    }
    .rate-value {
        font-size: 1.3em;
        color: #000;
        margin-bottom: 8px;
    }
</style>
</head>
<body>

<h1 style="text-align:center;">Exchange Rate Dashboard</h1>

<div class="dashboard">
    <?php foreach ($currencies as $code): ?>
        <div class="box">
            <h2><?= htmlspecialchars($code) ?> Rates</h2>
            <?php if (isset($rates[$code])): ?>
                <div><span class="rate-label">Date:</span> <?= htmlspecialchars($rates[$code]['date']) ?></div>
                <div><span class="rate-label">Buying Rate:</span> <span class="rate-value"><?= htmlspecialchars($rates[$code]['buying_rate']) ?></span></div>
                <div><span class="rate-label">Selling Rate:</span> <span class="rate-value"><?= htmlspecialchars($rates[$code]['selling_rate']) ?></span></div>
                <div><span class="rate-label">Middle Rate:</span> <span class="rate-value"><?= htmlspecialchars($rates[$code]['middle_rate']) ?></span></div>
            <?php else: ?>
                <p>Data not available</p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

</body>
</html>