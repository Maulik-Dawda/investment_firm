<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../engine/HierarchyEngine.php';

$action = $argv[1] ?? '--once';

echo "========================================================\n";
echo " Maulik Capital & AI Investment Firm (Database-Free)\n";
echo " 24/7 Live In-Memory Web & Market Stream Engine\n";
echo "========================================================\n";

if ($action === '--daemon') {
    echo "[+] Starting 24/7 Autonomous Background Live Engine (Pure In-Memory Live Feeds)...\n";
    echo "[+] Press Ctrl+C to terminate daemon.\n";
    while (true) {
        $res = HierarchyEngine::processFullHierarchyCycle();
        $tipStr = !empty($res['tips']) ? $res['tips'][0]['stock_symbol'] . ' (' . ($res['tips'][0]['win_probability']*100) . '% Win Prob)' : 'Scanning';
        echo sprintf("[%s] Live Tick processed. 615 Staff Synced. Latest Tip: %s\n", $res['timestamp'], $tipStr);
        sleep(4);
    }
}

// Default --once mode
echo "[+] Running 1 AI Analysis Hierarchy Cycle (In-Memory 500-Stock Stream)...\n";
$res = HierarchyEngine::processFullHierarchyCycle();
$tipStr = !empty($res['tips']) ? $res['tips'][0]['stock_symbol'] . ' (' . ($res['tips'][0]['win_probability']*100) . '% Win Prob)' : 'Scanning';
echo sprintf("[✔] Completed at %s. Stock Tip Generated: %s\n", $res['timestamp'], $tipStr);
