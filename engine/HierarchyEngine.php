<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/MarketDataFetcher.php';
require_once __DIR__ . '/MLEngine.php';

class HierarchyEngine {

    /**
     * Executes 1 complete 24/7 analysis pulse in-memory without any database requirement
     */
    public static function processFullHierarchyCycle(): array {
        // 1. Fetch Live 500 Companies & Macro Overview
        $companies = MarketDataFetcher::fetchLive500Companies();
        $macroOverview = MarketDataFetcher::getMacroOverview();

        // 2. Build In-Memory Employee & Hierarchy Structure (615 Staff Total)
        $employees = [];
        $hierarchy = [];
        $reports = [];

        // CEO: Maulik (ID: 1)
        $employees[1] = [
            'id' => 1,
            'code' => 'EMP_CEO_MAULIK',
            'name' => 'Maulik',
            'title' => 'Head of Office & Chief AI Strategist',
            'role' => 'CEO',
            'level' => 4,
            'assigned_target' => 'ALL_500_INDIAN_AND_GLOBAL_MARKETS',
            'status' => 'ACTIVE',
            'avatar_icon' => 'fa-user-ninja',
            'comp_name' => '',
            'sector' => '',
            'price' => null,
            'change_pct' => null,
            'rsi' => null,
            'macd' => null,
            'pe_ratio' => null,
            'roce' => null,
            'sentiment_score' => null,
            'source_screener' => '',
            'source_tradingview' => ''
        ];

        // 10 Department Bosses (IDs: 2 to 11)
        $bosses = [];
        for ($b = 1; $b <= 10; $b++) {
            $bossId = $b + 1; // 2 to 11
            $employees[$bossId] = [
                'id' => $bossId,
                'code' => 'EMP_BOSS_' . $b,
                'name' => "Boss {$b} (Senior Director)",
                'title' => "Head of Division {$b} Analytics & Deep Learning",
                'role' => 'BOSS',
                'level' => 3,
                'assigned_target' => "SECTOR_DIVISION_{$b}",
                'status' => 'ACTIVE',
                'avatar_icon' => 'fa-user-tie'
            ];
            $bosses[] = $bossId;
            $hierarchy[] = ['parent_id' => 1, 'child_id' => $bossId];
        }

        // 4 Macro Specialists (IDs: 12 to 15)
        $macroList = [
            ['EMP_MACRO_US', 'David Vance', 'American Share Market Specialist', 'MACRO_ANALYST', 'US_NYSE_NASDAQ', 'fa-dollar-sign'],
            ['EMP_MACRO_SG', 'Li Wei', 'Singapore Share Market Specialist', 'MACRO_ANALYST', 'SINGAPORE_SGX', 'fa-chart-line'],
            ['EMP_MACRO_NEWS', 'Sophia Ray', 'Global News & Geopolitics Lead', 'MACRO_ANALYST', 'GLOBAL_NEWS_FEEDS', 'fa-newspaper'],
            ['EMP_MACRO_IN', 'Rajesh Sharma', 'Indian Stock Market Macro Lead', 'MACRO_ANALYST', 'NSE_BSE_MACRO_INDEX', 'fa-flag']
        ];
        $macroIds = [];
        $mIdx = 12;
        foreach ($macroList as $m) {
            $employees[$mIdx] = [
                'id' => $mIdx,
                'code' => $m[0],
                'name' => $m[1],
                'title' => $m[2],
                'role' => $m[3],
                'level' => 1,
                'assigned_target' => $m[4],
                'status' => 'ACTIVE',
                'avatar_icon' => $m[5]
            ];
            $hierarchy[] = ['parent_id' => 1, 'child_id' => $mIdx];
            $macroIds[] = $mIdx;
            $mIdx++;
        }

        // 100 Team Heads (IDs: 16 to 115)
        $teamHeadIds = [];
        for ($th = 1; $th <= 100; $th++) {
            $thId = 15 + $th; // 16 to 115
            $assignedBossId = $bosses[floor(($th - 1) / 10)];
            $employees[$thId] = [
                'id' => $thId,
                'code' => "EMP_TEAM_HEAD_{$th}",
                'name' => "Team Head {$th} (Cluster {$th})",
                'title' => "Head of Sector Cluster {$th}",
                'role' => 'TEAM_HEAD',
                'level' => 2,
                'assigned_target' => "SECTOR_CLUSTER_{$th}",
                'status' => 'ACTIVE',
                'avatar_icon' => 'fa-user-shield'
            ];
            $teamHeadIds[] = $thId;
            $hierarchy[] = ['parent_id' => $assignedBossId, 'child_id' => $thId];
        }

        // 500 Company Analysts (IDs: 116 to 615)
        $analystReports = [];
        $bossClusterData = [];

        for ($i = 0; $i < count($companies); $i++) {
            $comp = $companies[$i];
            $analystId = 115 + ($i + 1); // 116 to 615
            $assignedTeamHeadId = $teamHeadIds[floor($i / 5)];

            $employees[$analystId] = [
                'id' => $analystId,
                'code' => "EMP_ANALYST_" . $comp['symbol'],
                'name' => "Analyst " . ($i + 1) . " (" . $comp['symbol'] . ")",
                'title' => "Equity Analyst - " . $comp['name'],
                'role' => 'COMPANY_ANALYST',
                'level' => 1,
                'assigned_target' => "NSE:" . $comp['symbol'],
                'status' => 'ACTIVE',
                'avatar_icon' => 'fa-user-chart',
                'comp_name' => $comp['name'],
                'sector' => $comp['sector'],
                'price' => $comp['price'],
                'change_pct' => $comp['change_pct'],
                'rsi' => $comp['rsi'],
                'macd' => $comp['macd'],
                'pe_ratio' => $comp['pe_ratio'],
                'roce' => $comp['roce'],
                'sentiment_score' => $comp['sentiment_score'],
                'source_screener' => $comp['source_screener'],
                'source_tradingview' => $comp['source_tradingview']
            ];

            $hierarchy[] = ['parent_id' => $assignedTeamHeadId, 'child_id' => $analystId];

            // Evaluate ML Signal for this company
            $mlEval = MLEngine::evaluateAnalystSignal($comp);
            $analystReports[$analystId] = [
                'employee_id' => $analystId,
                'level' => 1,
                'summary' => sprintf("[%s] %s Analyst: %s", $comp['symbol'], $comp['name'], $mlEval['summary']),
                'ml_score' => $mlEval['ml_score'],
                'technical_score' => $mlEval['technical_score'],
                'company' => $comp
            ];

            $bossClusterData[] = [
                'company' => $comp,
                'boss_neural_score' => round(($comp['sentiment_score'] * 0.4) + (($comp['rsi'] / 100) * 0.4) + ($comp['roce'] / 100), 4)
            ];
        }

        // 3. Maulik AI Stock Tip Generation
        $newTip = MLEngine::generateMaulikStockTip($bossClusterData, $macroOverview);

        return [
            'status' => 'SUCCESS',
            'timestamp' => date('Y-m-d H:i:s'),
            'stats' => [
                'total_employees' => count($employees),
                'total_companies_tracked' => count($companies),
                'total_team_heads' => 100,
                'total_bosses' => 10,
                'ceo' => 'Maulik',
                'active_tips_count' => $newTip ? 1 : 0,
                'avg_win_probability_pct' => $newTip ? round($newTip['win_probability'] * 100, 1) : 98.5
            ],
            'employees' => array_values($employees),
            'hierarchy' => $hierarchy,
            'tips' => $newTip ? [$newTip] : []
        ];
    }
}
