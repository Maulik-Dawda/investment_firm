<?php
require_once __DIR__ . '/../config.php';

class DB {
    private static ?PDO $instance = null;

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            $dbDir = dirname(DB_PATH);
            if (!is_dir($dbDir)) {
                mkdir($dbDir, 0777, true);
            }
            
            $firstTime = !file_exists(DB_PATH);
            
            self::$instance = new PDO('sqlite:' . DB_PATH);
            self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

            if ($firstTime) {
                self::initSchemaAndSeed();
            }
        }
        return self::$instance;
    }

    public static function initSchemaAndSeed(): void {
        $pdo = self::getConnection();
        $schemaSql = file_get_contents(__DIR__ . '/schema.sql');
        $pdo->exec($schemaSql);

        // Check if database is already seeded
        $stmt = $pdo->query("SELECT COUNT(*) FROM employees");
        if ((int)$stmt->fetchColumn() > 0) {
            return;
        }

        $pdo->beginTransaction();
        try {
            // 1. Insert Maulik (Level 4 - CEO / Head of Office)
            $stmt = $pdo->prepare("INSERT INTO employees (code, name, title, role, level, assigned_target, avatar_icon) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute(['EMP_CEO_MAULIK', 'Maulik', 'Head of Office & Chief AI Strategist', 'CEO', 4, 'ALL_GLOBAL_AND_INDIAN_MARKETS', 'fa-user-ninja']);
            $maulikId = (int)$pdo->lastInsertId();

            // 2. Insert Department Boss (Level 3)
            $stmt->execute(['EMP_BOSS_1', 'Vikramaditya (Senior Boss)', 'Head of Stock Analytics & Deep Learning', 'BOSS', 3, 'ALL_10_SECTOR_TEAMS', 'fa-user-tie']);
            $bossId = (int)$pdo->lastInsertId();

            // Connect Boss -> Maulik
            $pdo->prepare("INSERT INTO hierarchy (parent_id, child_id) VALUES (?, ?)")->execute([$maulikId, $bossId]);

            // 3. Insert Macro Analysts (Level 1 Special)
            $macroAnalysts = [
                ['EMP_MACRO_US', 'David Vance', 'American Share Market Specialist', 'MACRO_ANALYST', 1, 'US_NYSE_NASDAQ', 'fa-dollar-sign'],
                ['EMP_MACRO_SG', 'Li Wei', 'Singapore Share Market Specialist', 'MACRO_ANALYST', 1, 'SINGAPORE_SGX', 'fa-chart-line'],
                ['EMP_MACRO_NEWS', 'Sophia Ray', 'Global News & Geopolitics Lead', 'MACRO_ANALYST', 1, 'GLOBAL_NEWS_FEEDS', 'fa-newspaper'],
                ['EMP_MACRO_IN', 'Rajesh Sharma', 'Indian Stock Market Macro Lead', 'MACRO_ANALYST', 1, 'NSE_BSE_MACRO_INDEX', 'fa-flag']
            ];

            foreach ($macroAnalysts as $m) {
                $stmt->execute([$m[0], $m[1], $m[2], $m[3], $m[4], $m[5], $m[6]]);
                $macroId = (int)$pdo->lastInsertId();
                // Connect Macro Analysts directly -> Maulik
                $pdo->prepare("INSERT INTO hierarchy (parent_id, child_id) VALUES (?, ?)")->execute([$maulikId, $macroId]);
            }

            // 4. Seed Top 50 Indian Stock Market Companies
            $indianCompanies = [
                ['RELIANCE', 'Reliance Industries Ltd', 'Energy & Telecom', 2950.50, 1.45, 24.5, 22.1],
                ['TCS', 'Tata Consultancy Services', 'IT & Software', 4180.20, -0.65, 28.2, 38.5],
                ['HDFCBANK', 'HDFC Bank Ltd', 'Banking & Finance', 1640.80, 0.85, 18.5, 16.2],
                ['INFY', 'Infosys Ltd', 'IT & Software', 1820.40, 1.20, 25.1, 31.4],
                ['ICICIBANK', 'ICICI Bank Ltd', 'Banking & Finance', 1190.10, 0.95, 17.8, 15.6],
                ['SBIN', 'State Bank of India', 'Banking & Finance', 840.60, 2.10, 10.4, 14.8],
                ['BHARTIARTL', 'Bharti Airtel Ltd', 'Telecom', 1480.30, 1.15, 45.2, 19.5],
                ['ITC', 'ITC Ltd', 'FMCG', 495.70, 0.40, 26.5, 34.1],
                ['LT', 'Larsen & Toubro Ltd', 'Infrastructure', 3620.00, 1.80, 31.2, 16.9],
                ['TATAMOTORS', 'Tata Motors Ltd', 'Automotive', 1080.50, 3.40, 14.2, 21.0],
                ['SUNPHARMA', 'Sun Pharmaceutical Ltd', 'Pharmaceuticals', 1740.90, 0.75, 36.4, 20.8],
                ['TITAN', 'Titan Company Ltd', 'Consumer Goods', 3550.00, -0.30, 82.1, 24.6],
                ['AXISBANK', 'Axis Bank Ltd', 'Banking & Finance', 1230.40, 0.50, 13.6, 15.1],
                ['ASIANPAINT', 'Asian Paints Ltd', 'Paints & Consumer', 2980.20, -1.10, 52.4, 27.8],
                ['MARUTI', 'Maruti Suzuki India Ltd', 'Automotive', 12450.00, 1.05, 28.9, 18.4],
                ['BAJFINANCE', 'Bajaj Finance Ltd', 'NBFC & Finance', 6890.00, 2.25, 30.1, 17.5],
                ['NTPC', 'NTPC Ltd', 'Power & Utilities', 412.50, 1.95, 15.6, 12.8],
                ['HCLTECH', 'HCL Technologies Ltd', 'IT & Software', 1690.80, 0.80, 26.3, 30.2],
                ['M&M', 'Mahindra & Mahindra Ltd', 'Automotive', 2890.00, 2.70, 22.4, 18.9],
                ['TATASTEEL', 'Tata Steel Ltd', 'Metals & Mining', 178.40, 1.60, 12.1, 14.2],
                ['POWERGRID', 'Power Grid Corporation', 'Power & Utilities', 345.20, 0.90, 18.2, 16.5],
                ['ULTRACEMCO', 'UltraTech Cement Ltd', 'Building Materials', 11200.00, 1.30, 42.0, 15.8],
                ['INDUSINDBK', 'IndusInd Bank Ltd', 'Banking & Finance', 1420.50, -0.80, 13.9, 14.6],
                ['NESTLEIND', 'Nestle India Ltd', 'FMCG', 2540.00, 0.20, 75.4, 125.0],
                ['HINDALCO', 'Hindalco Industries Ltd', 'Metals & Mining', 685.00, 2.10, 11.8, 13.9],
                ['GRASIM', 'Grasim Industries Ltd', 'Building & Textiles', 2680.00, 0.95, 24.1, 11.2],
                ['COALINDIA', 'Coal India Ltd', 'Energy & Mining', 525.60, 2.85, 8.5, 48.2],
                ['TECHM', 'Tech Mahindra Ltd', 'IT & Software', 1490.00, 1.40, 31.0, 19.5],
                ['ADANIENT', 'Adani Enterprises Ltd', 'Conglomerate', 3150.00, 3.80, 88.5, 14.1],
                ['WIPRO', 'Wipro Ltd', 'IT & Software', 520.40, 0.60, 21.0, 18.2],
                ['JSWSTEEL', 'JSW Steel Ltd', 'Metals & Mining', 940.20, 1.15, 23.4, 15.6],
                ['ONGC', 'Oil & Natural Gas Corp', 'Energy', 328.50, 2.40, 7.8, 22.1],
                ['KOTAKBANK', 'Kotak Mahindra Bank', 'Banking & Finance', 1790.00, 0.35, 21.5, 13.9],
                ['BAJAJFINSV', 'Bajaj Finserv Ltd', 'Financial Services', 1620.00, 1.50, 33.2, 14.8],
                ['SBILIFE', 'SBI Life Insurance', 'Insurance', 1780.00, 0.70, 78.0, 16.5],
                ['DRREDDY', 'Dr Reddys Laboratories', 'Pharmaceuticals', 6890.00, 1.05, 19.8, 22.4],
                ['CIPLA', 'Cipla Ltd', 'Pharmaceuticals', 1560.00, 0.85, 27.4, 21.2],
                ['TATACONSUM', 'Tata Consumer Products', 'FMCG', 1190.00, 0.45, 82.5, 13.8],
                ['EICHERMOT', 'Eicher Motors Ltd', 'Automotive', 4850.00, 1.75, 34.0, 25.1],
                ['BPCL', 'Bharat Petroleum Corp', 'Energy', 360.50, 1.90, 5.8, 24.8],
                ['DIVISLAB', 'Divis Laboratories Ltd', 'Pharmaceuticals', 4980.00, 1.25, 68.2, 19.4],
                ['HEROMOTOCO', 'Hero MotoCorp Ltd', 'Automotive', 5420.00, 1.10, 26.1, 23.5],
                ['APOLLOHOSP', 'Apollo Hospitals Ltd', 'Healthcare', 6750.00, 2.05, 71.4, 17.9],
                ['BAJAJ-AUTO', 'Bajaj Auto Ltd', 'Automotive', 9850.00, 1.65, 31.8, 29.4],
                ['UPL', 'UPL Ltd', 'Agro Chemicals', 580.40, -1.25, 18.2, 11.4],
                ['BRITANNIA', 'Britannia Industries', 'FMCG', 5680.00, 0.55, 54.1, 46.2],
                ['LTIM', 'LTIMindtree Ltd', 'IT & Software', 5420.00, 1.35, 32.5, 28.1],
                ['ADANIPORTS', 'Adani Ports & SEZ', 'Infrastructure', 1490.00, 2.60, 35.8, 16.4],
                ['TRENT', 'Trent Ltd (Westside)', 'Retail', 6950.00, 4.20, 145.0, 26.8],
                ['BEL', 'Bharat Electronics Ltd', 'Defense & Tech', 315.00, 3.10, 48.2, 28.5]
            ];

            $compStmt = $pdo->prepare("INSERT INTO companies (symbol, name, sector, price, change_pct, pe_ratio, roce, source_screener, source_tradingview) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            foreach ($indianCompanies as $c) {
                $screenerUrl = "https://www.screener.in/company/" . $c[0] . "/consolidated/";
                $tvUrl = "https://www.tradingview.com/symbols/NSE-" . $c[0] . "/";
                $compStmt->execute([$c[0], $c[1], $c[2], $c[3], $c[4], $c[5], $c[6], $screenerUrl, $tvUrl]);
            }

            // 5. Create 10 Team Heads (Level 2) and connect them to Boss
            $teamHeads = [];
            for ($th = 1; $th <= 10; $th++) {
                $thCode = "EMP_TEAM_HEAD_" . $th;
                $thName = "Team Head " . $th . " (Cluster " . $th . ")";
                $thTitle = "Head of Sector Cluster " . $th;
                $stmt->execute([$thCode, $thName, $thTitle, 'TEAM_HEAD', 2, 'SECTOR_CLUSTER_' . $th, 'fa-user-shield']);
                $thId = (int)$pdo->lastInsertId();
                $teamHeads[] = $thId;

                // Connect Team Head -> Boss
                $pdo->prepare("INSERT INTO hierarchy (parent_id, child_id) VALUES (?, ?)")->execute([$bossId, $thId]);
            }

            // 6. Create 50 Company Analysts (Level 1)
            // Exactly 5 Company Analysts report to each Team Head (50 total / 10 Team Heads = 5 per head)
            for ($i = 0; $i < count($indianCompanies); $i++) {
                $comp = $indianCompanies[$i];
                $empCode = "EMP_ANALYST_" . $comp[0];
                $empName = "Analyst " . ($i + 1) . " (" . $comp[0] . ")";
                $empTitle = "Equity Research Analyst - " . $comp[1];
                $target = "NSE:" . $comp[0];
                
                $stmt->execute([$empCode, $empName, $empTitle, 'COMPANY_ANALYST', 1, $target, 'fa-user-chart']);
                $analystId = (int)$pdo->lastInsertId();

                // Determine Team Head: 5 employees per Team Head
                $assignedTeamHeadId = $teamHeads[floor($i / 5)];

                // Connect Company Analyst -> Team Head
                $pdo->prepare("INSERT INTO hierarchy (parent_id, child_id) VALUES (?, ?)")->execute([$assignedTeamHeadId, $analystId]);
            }

            $pdo->commit();
        } catch (Exception $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
