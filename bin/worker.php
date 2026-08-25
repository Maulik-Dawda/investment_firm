<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../engine/HierarchyEngine.php';

$action = $argv[1] ?? '--daemon';

echo "========================================================\n";
echo " Maulik Capital & AI Investment Firm (Database-Free)\n";
echo " High-Conviction Positional Swing Signal Engine\n";
echo "========================================================\n";

if ($action === '--once') {
    echo "[+] Executing High-Conviction AI Quality Gate Scan across 500 Companies...\n";
    $res = HierarchyEngine::processFullHierarchyCycle();
    $tip = !empty($res['tips']) ? $res['tips'][0] : null;
    if ($tip) {
        echo sprintf("[✔] HIGH CONVICTION SIGNAL DETECTED at %s:\n", $tip['timestamp']);
        echo sprintf("    Stock: %s (%s) [%s]\n", $tip['company_name'], $tip['stock_symbol'], $tip['cap_category']);
        echo sprintf("    Action: %s | Live Entry: ₹%.2f | 1-Mo Target: ₹%.2f (+%.1f%%) | Stop Loss: ₹%.2f\n", $tip['action'], $tip['buy_price'], $tip['target_price'], $tip['expected_return_pct'], $tip['stop_loss']);
        echo sprintf("    Win Probability: %.1f%%\n", $tip['win_probability'] * 100);
        echo sprintf("    Rationale: %s\n", $tip['rationale']);
    } else {
        echo "[!] Scan complete. No stock met the strict 96.5%+ High-Conviction Quality Gate criteria during this scan.\n";
    }
    exit(0);
}

echo "[+] Starting 24/7 High-Conviction Quality Monitor (Scans continuous live feeds for 96.5%+ Win Probability signals)...\n";
echo "[+] Press Ctrl+C to terminate daemon.\n";

while (true) {
    $res = HierarchyEngine::processFullHierarchyCycle();
    $tip = !empty($res['tips']) ? $res['tips'][0] : null;

    if ($tip) {
        echo sprintf("[%s] HIGH CONVICTION SIGNAL! %s (%s) @ ₹%.2f | 1-Mo Target: ₹%.2f (+%.1f%%) | SL: ₹%.2f | Win Prob: %.1f%%\n",
            date('Y-m-d H:i:s'),
            $tip['stock_symbol'],
            $tip['action'],
            $tip['buy_price'],
            $tip['target_price'],
            $tip['expected_return_pct'],
            $tip['stop_loss'],
            $tip['win_probability'] * 100
        );
    } else {
        echo sprintf("[%s] Quality Scan complete. 615 staff synced. Filtering for 96.5%%+ High Conviction signals...\n", date('Y-m-d H:i:s'));
    }

    sleep(15);
}
