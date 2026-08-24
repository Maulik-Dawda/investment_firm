<?php
function getLivePrice($symbol) {
    $url = "https://query1.finance.yahoo.com/v8/finance/chart/{$symbol}.NS?interval=1m";
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');
    curl_setopt($ch, CURLOPT_TIMEOUT, 5);
    $res = curl_exec($ch);
    curl_close($ch);
    $data = json_decode($res, true);
    if (isset($data['chart']['result'][0]['meta']['regularMarketPrice'])) {
        $meta = $data['chart']['result'][0]['meta'];
        $price = $meta['regularMarketPrice'];
        $prev = $meta['chartPreviousClose'];
        $changePct = round((($price - $prev) / $prev) * 100, 2);
        return ['price' => $price, 'change_pct' => $changePct, 'status' => 'LIVE'];
    }
    return null;
}

$colpal = getLivePrice('COLPAL');
var_dump($colpal);
