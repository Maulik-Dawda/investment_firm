<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../engine/HierarchyEngine.php';

$action = $argv[1] ?? '--daemon';

echo "========================================================\n";
echo " Maulik Capital & AI Investment Firm (Database-Free)\n";
echo " 24/7 Live 5-Minute Market Stream & AI Stock Tips Daemon\n";
echo "========================================================\n";

if ($action === '--once') {
    echo "[+] Executing 1 Live AI Scan Cycle across 500 Companies...\n";
    $res = HierarchyEngine::processFullHierarchyCycle();
    $tip = !empty($res['tips']) ? $res['tips'][0] : null;
    if ($tip) {
        echo sprintf("[✔] Live Tip Generated at %s:\n", $tip['timestamp']);
        echo sprintf("    Stock: %s (%s)\n", $tip['company_name'], $tip['stock_symbol']);
        echo sprintf("    Action: %s | Live Price: ₹%.2f | Target: ₹%.2f (+%.1f%%) | Stop Loss: ₹%.2f\n", $tip['action'], $tip['buy_price'], $tip['target_price'], $tip['expected_return_pct'], $tip['stop_loss']);
        echo sprintf("    Win Probability: %.1f%%\n", $tip['win_probability'] * 100);
        echo sprintf("    Rationale: %s\n", $tip['rationale']);
    } else {
        echo "[!] Scanning completed. High probability criteria pending.\n";
    }
    exit(0);
}

echo "[+] Starting 24/7 Autonomous Daemon (Runs Live AI Scan & Tip Emission every 5 minutes / 300 seconds)...\n";
echo "[+] Press Ctrl+C to terminate daemon.\n";

while (true) {
    $res = HierarchyEngine::processFullHierarchyCycle();
    $tip = !empty($res['tips']) ? $res['tips'][0] : null;

    if ($tip) {
        echo sprintf("[%s] Live 5-Min Scan Complete! Tip Emitted: %s (%s) @ ₹%.2f | Target: ₹%.2f | Stop Loss: ₹%.2f | Win Prob: %.1f%%\n",
            date('Y-m-d H:i:s'),
            $tip['stock_symbol'],
            $tip['action'],
            $tip['buy_price'],
            $tip['target_price'],
            $tip['stop_loss'],
            $tip['win_probability'] * 100
        );
    } else {
        echo sprintf("[%s] Live 5-Min Scan Complete. 615 staff synced.\n", date('Y-m-d H:i:s'));
    }

    echo "[+] Sleeping for 5 minutes (300s) until next live AI scan...\n";
    sleep(300);
}
