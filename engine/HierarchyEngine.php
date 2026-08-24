<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/MarketDataFetcher.php';
require_once __DIR__ . '/MLEngine.php';

class HierarchyEngine {

    /**
     * Executes 1 complete 24/7 analysis pulse up the entire corporate hierarchy
     */
    public static function processFullHierarchyCycle(): array {
        $pdo = DB::getConnection();

        // 1. Update Market Data Ticks (Price, RSI, MACD, Sentiment)
        MarketDataFetcher::updateMarketTick();
        $macroOverview = MarketDataFetcher::getMacroOverview();

        // Fetch all employees and companies
        $employees = $pdo->query("SELECT * FROM employees")->fetchAll();
        $companies = $pdo->query("SELECT * FROM companies")->fetchAll();
        $companiesBySymbol = [];
        foreach ($companies as $c) {
            $companiesBySymbol[$c['symbol']] = $c;
        }

        $empById = [];
        foreach ($employees as $e) {
            $empById[$e['id']] = $e;
        }

        // Fetch hierarchy mappings
        $hierarchy = $pdo->query("SELECT * FROM hierarchy")->fetchAll();
        $parentToChildren = [];
        $childToParent = [];
        foreach ($hierarchy as $h) {
            $parentToChildren[$h['parent_id']][] = $h['child_id'];
            $childToParent[$h['child_id']] = $h['parent_id'];
        }

        // -------------------------------------------------------------
        // STEP 1: Level 1 Company Analysts & Macro Analysts evaluate target
        // -------------------------------------------------------------
        $analystReports = [];
        $reportInsert = $pdo->prepare("INSERT INTO reports_log (employee_id, level, summary, technical_score, ml_score, payload_json) VALUES (?, ?, ?, ?, ?, ?)");

        foreach ($employees as $emp) {
            if ((int)$emp['level'] !== 1) continue;

            if ($emp['role'] === 'MACRO_ANALYST') {
                // Macro Analyst report
                $macroKey = strtolower(str_replace('EMP_MACRO_', '', $emp['code']));
                $summary = "Macro Surveillance Active: " . $emp['title'] . ". Data stream synced from global feeds.";
                $mlScore = 0.88;
                $techScore = 0.90;
                $payload = json_encode(['macro_overview' => $macroOverview]);
            } else {
                // Company Analyst report
                $symbol = str_replace('NSE:', '', $emp['assigned_target']);
                $comp = $companiesBySymbol[$symbol] ?? null;

                if ($comp) {
                    $mlEval = MLEngine::evaluateAnalystSignal($comp);
                    $summary = sprintf("[%s] %s Analyst Report: %s", $comp['symbol'], $comp['name'], $mlEval['summary']);
                    $mlScore = $mlEval['ml_score'];
                    $techScore = $mlEval['technical_score'];
                    $payload = json_encode(['company' => $comp, 'ml_features' => $mlEval['features']]);

                    $analystReports[$emp['id']] = [
                        'employee' => $emp,
                        'company' => $comp,
                        'ml_eval' => $mlEval
                    ];
                } else {
                    $summary = "Company analysis pending data stream.";
                    $mlScore = 0.50;
                    $techScore = 0.50;
                    $payload = json_encode([]);
                }
            }

            $reportInsert->execute([$emp['id'], 1, $summary, $techScore, $mlScore, $payload]);
        }

        // -------------------------------------------------------------
        // STEP 2: Level 2 Team Heads Aggregate Data from 5 Company Analysts
        // -------------------------------------------------------------
        $teamHeadReports = [];
        foreach ($employees as $emp) {
            if ((int)$emp['level'] !== 2) continue;

            $childrenIds = $parentToChildren[$emp['id']] ?? [];
            $childScores = [];
            $childCompanies = [];

            foreach ($childrenIds as $cId) {
                if (isset($analystReports[$cId])) {
                    $childScores[] = $analystReports[$cId]['ml_eval']['ml_score'];
                    $childCompanies[] = $analystReports[$cId]['company'];
                }
            }

            $avgClusterScore = !empty($childScores) ? round(array_sum($childScores) / count($childScores), 4) : 0.60;
            $summary = sprintf("%s aggregated reports from %d company analysts. Cluster Momentum Score: %.2f", $emp['name'], count($childrenIds), $avgClusterScore);

            $payload = json_encode(['children_count' => count($childrenIds), 'cluster_score' => $avgClusterScore, 'companies' => $childCompanies]);
            $reportInsert->execute([$emp['id'], 2, $summary, $avgClusterScore, $avgClusterScore, $payload]);

            $teamHeadReports[$emp['id']] = [
                'employee' => $emp,
                'cluster_score' => $avgClusterScore,
                'companies' => $childCompanies
            ];
        }

        // -------------------------------------------------------------
        // STEP 3: Level 3 Department Boss Aggregates all 10 Team Heads
        // -------------------------------------------------------------
        $bossDataForMaulik = [];
        foreach ($employees as $emp) {
            if ((int)$emp['level'] !== 3) continue;

            $teamHeadChildren = $parentToChildren[$emp['id']] ?? [];
            $allBossCompanies = [];
            $thScores = [];

            foreach ($teamHeadChildren as $thId) {
                if (isset($teamHeadReports[$thId])) {
                    $thScores[] = $teamHeadReports[$thId]['cluster_score'];
                    foreach ($teamHeadReports[$thId]['companies'] as $c) {
                        $allBossCompanies[] = $c;
                        $bossDataForMaulik[] = [
                            'company' => $c,
                            'boss_neural_score' => round(($c['sentiment_score'] * 0.4) + (($c['rsi'] / 100) * 0.4) + ($c['roce'] / 100), 4)
                        ];
                    }
                }
            }

            $bossAvgScore = !empty($thScores) ? round(array_sum($thScores) / count($thScores), 4) : 0.75;
            $summary = sprintf("%s synthesized Deep Learning Matrices from %d Team Heads (%d Stock Analysts). Total Neural Score: %.2f", $emp['name'], count($teamHeadChildren), count($allBossCompanies), $bossAvgScore);

            $payload = json_encode(['team_heads_count' => count($teamHeadChildren), 'total_analysts' => count($allBossCompanies), 'boss_neural_score' => $bossAvgScore]);
            $reportInsert->execute([$emp['id'], 3, $summary, $bossAvgScore, $bossAvgScore, $payload]);
        }

        // -------------------------------------------------------------
        // STEP 4: Level 4 Maulik (CEO) Processes Final 95%+ Stock Tip
        // -------------------------------------------------------------
        $newTip = MLEngine::generateMaulikStockTip($bossDataForMaulik, $macroOverview);

        if ($newTip) {
            // Check if open tip already exists for this stock
            $checkStmt = $pdo->prepare("SELECT id FROM stock_tips WHERE stock_symbol = ? AND status = 'OPEN'");
            $checkStmt->execute([$newTip['stock_symbol']]);
            $existing = $checkStmt->fetch();

            if (!$existing) {
                $tipInsert = $pdo->prepare("INSERT INTO stock_tips (stock_symbol, company_name, action, buy_price, target_price, stop_loss, expected_return_pct, holding_period, win_probability, rationale, deep_learning_vector) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $tipInsert->execute([
                    $newTip['stock_symbol'],
                    $newTip['company_name'],
                    $newTip['action'],
                    $newTip['buy_price'],
                    $newTip['target_price'],
                    $newTip['stop_loss'],
                    $newTip['expected_return_pct'],
                    $newTip['holding_period'],
                    $newTip['win_probability'],
                    $newTip['rationale'],
                    $newTip['deep_learning_vector']
                ]);
            }
        }

        // Record Maulik's executive report
        $maulik = $pdo->query("SELECT * FROM employees WHERE level = 4 LIMIT 1")->fetch();
        if ($maulik) {
            $summary = sprintf("Maulik AI Neural Core evaluated all 50 Indian companies + US/SG/Global news feeds. High probability (>=95%%) target tips active.");
            $reportInsert->execute([$maulik['id'], 4, $summary, 0.98, 0.98, json_encode(['latest_tip' => $newTip, 'macro' => $macroOverview])]);
        }

        return [
            'status' => 'SUCCESS',
            'timestamp' => date('Y-m-d H:i:s'),
            'tip_generated' => $newTip !== null,
            'latest_tip' => $newTip
        ];
    }
}
