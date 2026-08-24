<?php
function fetchRealLiveAll(array $symbols): array {
    $chunks = array_chunk($symbols, 30);
    $allResults = [];

    foreach ($chunks as $chunk) {
        $mh = curl_multi_init();
        $curlArray = [];

        foreach ($chunk as $sym) {
            $url = "https://query1.finance.yahoo.com/v8/finance/chart/{$sym}.NS?interval=1d&range=1d";
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
            curl_setopt($ch, CURLOPT_TIMEOUT, 3);
            curl_multi_add_handle($mh, $ch);
            $curlArray[$sym] = $ch;
        }

        $running = null;
        do {
            curl_multi_exec($mh, $running);
            curl_multi_select($mh, 1);
        } while ($running > 0);

        foreach ($curlArray as $sym => $ch) {
            $res = curl_multi_getcontent($ch);
            curl_multi_remove_handle($mh, $ch);
            curl_close($ch);

            if ($res) {
                $data = json_decode($res, true);
                if (isset($data['chart']['result'][0]['meta']['regularMarketPrice'])) {
                    $meta = $data['chart']['result'][0]['meta'];
                    $price = (float)$meta['regularMarketPrice'];
                    $prev = (float)($meta['chartPreviousClose'] ?? $price);
                    $changePct = $prev > 0 ? round((($price - $prev) / $prev) * 100, 2) : 0.0;

                    $allResults[$sym] = [
                        'price' => round($price, 2),
                        'change_pct' => $changePct,
                        'fiftyTwoWeekHigh' => $meta['fiftyTwoWeekHigh'] ?? null,
                        'fiftyTwoWeekLow' => $meta['fiftyTwoWeekLow'] ?? null
                    ];
                }
            }
        }
        curl_multi_close($mh);
    }

    return $allResults;
}

$symbols = ['RELIANCE', 'TCS', 'HDFCBANK', 'INFY', 'ICICIBANK', 'SBIN', 'BHARTIARTL', 'ITC', 'LT', 'TATAMOTORS', 'SUNPHARMA', 'TITAN', 'AXISBANK', 'MARUTI', 'BAJFINANCE', 'NTPC', 'HCLTECH', 'TATASTEEL', 'POWERGRID', 'ULTRACEMCO', 'COLPAL', 'ADANIENT', 'WIPRO', 'JSWSTEEL', 'ONGC', 'KOTAKBANK', 'BAJAJFINSV', 'DRREDDY', 'CIPLA', 'TATACONSUM', 'EICHERMOT', 'BPCL', 'DIVISLAB', 'HEROMOTOCO', 'APOLLOHOSP', 'BAJAJ-AUTO', 'UPL', 'BRITANNIA', 'LTIM', 'ADANIPORTS', 'TRENT', 'BEL', 'HAL', 'CANBK'];

$results = fetchRealLiveAll($symbols);
echo "Successfully fetched " . count($results) . " / " . count($symbols) . " REAL LIVE exchange prices!\n\n";

foreach ($results as $sym => $d) {
    echo sprintf("%-15s | Live Exchange Price: ₹%-10.2f | Change: %-6s%%\n", $sym, $d['price'], ($d['change_pct'] >= 0 ? '+' : '') . $d['change_pct']);
}
