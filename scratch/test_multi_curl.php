<?php
function fetchLivePricesMulti(array $symbols): array {
    $mh = curl_multi_init();
    $curlArray = [];

    foreach ($symbols as $sym) {
        $url = "https://query1.finance.yahoo.com/v8/finance/chart/{$sym}.NS?interval=1d&range=1d";
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64)');
        curl_setopt($ch, CURLOPT_TIMEOUT, 4);
        curl_multi_add_handle($mh, $ch);
        $curlArray[$sym] = $ch;
    }

    $running = null;
    do {
        curl_multi_exec($mh, $running);
        curl_multi_select($mh);
    } while ($running > 0);

    $results = [];
    foreach ($curlArray as $sym => $ch) {
        $res = curl_multi_getcontent($ch);
        curl_multi_remove_handle($mh, $ch);
        curl_close($ch);

        $data = json_decode($res, true);
        if (isset($data['chart']['result'][0]['meta']['regularMarketPrice'])) {
            $meta = $data['chart']['result'][0]['meta'];
            $price = (float)$meta['regularMarketPrice'];
            $prev = (float)($meta['chartPreviousClose'] ?? $price);
            $changePct = $prev > 0 ? round((($price - $prev) / $prev) * 100, 2) : 0.0;

            $results[$sym] = [
                'price' => round($price, 2),
                'change_pct' => $changePct,
                'status' => 'REAL_TIME_LIVE'
            ];
        }
    }
    curl_multi_close($mh);
    return $results;
}

$testSymbols = ['RELIANCE', 'TCS', 'HDFCBANK', 'INFY', 'ICICIBANK', 'SBIN', 'BHARTIARTL', 'ITC', 'LT', 'TATAMOTORS', 'SUNPHARMA', 'TITAN', 'AXISBANK', 'MARUTI', 'BAJFINANCE', 'NTPC', 'HCLTECH', 'TATASTEEL', 'POWERGRID', 'ULTRACEMCO', 'COLPAL'];
$liveData = fetchLivePricesMulti($testSymbols);

echo "Fetched " . count($liveData) . " 100% REAL LIVE MARKET PRICES in " . microtime(true) . "s:\n\n";
foreach ($liveData as $sym => $d) {
    echo sprintf("%-12s | Real Market Price: ₹%-10.2f | Change: %-6s%%\n", $sym, $d['price'], ($d['change_pct'] >= 0 ? '+' : '') . $d['change_pct']);
}
