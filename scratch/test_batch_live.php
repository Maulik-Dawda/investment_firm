<?php
$symbols = ['RELIANCE.NS', 'TCS.NS', 'HDFCBANK.NS', 'INFY.NS', 'ICICIBANK.NS', 'SBIN.NS', 'BHARTIARTL.NS', 'ITC.NS', 'LT.NS', 'TATAMOTORS.NS', 'SUNPHARMA.NS', 'TITAN.NS', 'AXISBANK.NS', 'ASIANPAINT.NS', 'MARUTI.NS', 'BAJFINANCE.NS', 'NTPC.NS', 'HCLTECH.NS', 'M%26M.NS', 'TATASTEEL.NS', 'POWERGRID.NS', 'ULTRACEMCO.NS', 'INDUSINDBK.NS', 'NESTLEIND.NS', 'HINDALCO.NS', 'GRASIM.NS', 'COALINDIA.NS', 'TECHM.NS', 'ADANIENT.NS', 'WIPRO.NS', 'JSWSTEEL.NS', 'ONGC.NS', 'KOTAKBANK.NS', 'BAJAJFINSV.NS', 'SBILIFE.NS', 'DRREDDY.NS', 'CIPLA.NS', 'TATACONSUM.NS', 'EICHERMOT.NS', 'BPCL.NS', 'DIVISLAB.NS', 'HEROMOTOCO.NS', 'APOLLOHOSP.NS', 'BAJAJ-AUTO.NS', 'UPL.NS', 'BRITANNIA.NS', 'LTIM.NS', 'ADANIPORTS.NS', 'TRENT.NS', 'BEL.NS', 'COLPAL.NS'];

$url = 'https://query1.finance.yahoo.com/v7/finance/quote?symbols=' . implode(',', $symbols);
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
curl_setopt($ch, CURLOPT_TIMEOUT, 6);
$res = curl_exec($ch);
curl_close($ch);

$data = json_decode($res, true);
$quotes = $data['quoteResponse']['result'] ?? [];
echo "Fetched " . count($quotes) . " real live quotes from Yahoo Finance!\n\n";

foreach ($quotes as $q) {
    $sym = str_replace('.NS', '', $q['symbol']);
    $price = $q['regularMarketPrice'] ?? 0;
    $change = round($q['regularMarketChangePercent'] ?? 0, 2);
    $pe = round($q['trailingPE'] ?? 20.0, 1);
    $fiftyTwoWeekHigh = $q['fiftyTwoWeekHigh'] ?? 0;
    $fiftyTwoWeekLow = $q['fiftyTwoWeekLow'] ?? 0;
    echo sprintf("%-15s | Live Price: ₹%-8.2f | Change: %-6s%% | PE: %-5.1f\n", $sym, $price, ($change >= 0 ? '+' : '') . $change, $pe);
}
