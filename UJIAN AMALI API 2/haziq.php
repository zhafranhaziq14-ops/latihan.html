<?php
$context = stream_context_create([
    "http" => [
        "method" => "GET",
        "header" => "Accept: application/vnd.BNM.API.v1+json\r\n"
    ]
]);

$json = @file_get_contents('https://api.bnm.gov.my/public/exchange-rate', false, $context);

$currencies = ['CAD', 'AUD', 'JPY'];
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

// Kalau Middle Rate kosong, kira purata Buying dan Selling
foreach ($rates as $kod => $r) {
    if (($r['middle_rate'] ?? null) === null
        && isset($r['buying_rate'], $r['selling_rate'])) {
        $rates[$kod]['middle_rate'] = ($r['buying_rate'] + $r['selling_rate']) / 2;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Exchange Rate Dashboard</title>
<link rel="stylesheet" href="haziq.css">
</head>
<body>

<div class="topbar">
    <span id="jam"></span>
</div>

<h1 style="text-align:center;">Exchange Rate Dashboard</h1>

<div class="dashboard">
    <?php foreach ($currencies as $code): ?>
        <div class="box">
            <h2><?= htmlspecialchars($code) ?> Rates</h2>
            <?php if (isset($rates[$code])): ?>
                <div><span class="rate-label">Date:</span> <?= htmlspecialchars($rates[$code]['date'] ?? '-') ?></div>
                <div><span class="rate-label">Buying Rate:</span> <span class="rate-value"><?= htmlspecialchars($rates[$code]['buying_rate'] ?? '-') ?></span></div>
                <div><span class="rate-label">Selling Rate:</span> <span class="rate-value"><?= htmlspecialchars($rates[$code]['selling_rate'] ?? '-') ?></span></div>
                <div><span class="rate-label">Middle Rate:</span> <span class="rate-value"><?= htmlspecialchars($rates[$code]['middle_rate'] ?? '-') ?></span></div>
            <?php else: ?>
                <p>Data not available</p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<script src="haziq.js"></script>

</body>
</html>