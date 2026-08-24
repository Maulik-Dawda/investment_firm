<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../engine/HierarchyEngine.php';

$action = $argv[1] ?? '--once';

echo "========================================================\n";
echo " Maulik Capital & AI Investment Firm - 24/7 Engine CLI\n";
echo "========================================================\n";

if ($action === '--init') {
    echo "[+] Initializing SQLite Database & Seeding Corporate Hierarchy...\n";
    DB::initSchemaAndSeed();
    echo "[✔] Corporate hierarchy, Maulik, Department Boss, 10 Team Heads, 4 Macro Specialists, and 50 Company Analysts initialized successfully!\n";
    exit(0);
}

if ($action === '--daemon') {
    echo "[+] Starting 24/7 Autonomous Background Live Engine Daemon...\n";
    echo "[+] Press Ctrl+C to terminate daemon.\n";
    while (true) {
        $res = HierarchyEngine::processFullHierarchyCycle();
        echo sprintf("[%s] Tick processed. Tip Generated: %s\n", $res['timestamp'], $res['tip_generated'] ? 'YES (' . $res['latest_tip']['stock_symbol'] . ')' : 'NO');
        sleep(5);
    }
}

// Default --once mode
echo "[+] Running 1 AI Analysis Hierarchy Cycle...\n";
$res = HierarchyEngine::processFullHierarchyCycle();
echo sprintf("[✔] Completed at %s. Stock Tip Generated: %s\n", $res['timestamp'], $res['tip_generated'] ? $res['latest_tip']['stock_symbol'] . ' (' . ($res['latest_tip']['win_probability']*100) . '% Win Prob)' : 'None (Scanning)');
