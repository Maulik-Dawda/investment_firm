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

        // Wipe clean for full 500-company re-seeding if requested
        $pdo->exec("DELETE FROM hierarchy");
        $pdo->exec("DELETE FROM employees");
        $pdo->exec("DELETE FROM companies");
        $pdo->exec("DELETE FROM reports_log");
        $pdo->exec("DELETE FROM stock_tips");

        $pdo->beginTransaction();
        try {
            // 1. Insert Maulik (Level 4 - CEO / Head of Office)
            $stmt = $pdo->prepare("INSERT INTO employees (code, name, title, role, level, assigned_target, avatar_icon) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute(['EMP_CEO_MAULIK', 'Maulik', 'Head of Office & Chief AI Strategist', 'CEO', 4, 'ALL_500_INDIAN_AND_GLOBAL_MARKETS', 'fa-user-ninja']);
            $maulikId = (int)$pdo->lastInsertId();

            // 2. Insert 10 Department Bosses (Level 3 - 1 Boss for every 10 Team Heads)
            $bosses = [];
            for ($b = 1; $b <= 10; $b++) {
                $bossCode = "EMP_BOSS_" . $b;
                $bossName = "Boss " . $b . " (Senior Director)";
                $bossTitle = "Head of Division " . $b . " Analytics & Deep Learning";
                $stmt->execute([$bossCode, $bossName, $bossTitle, 'BOSS', 3, 'SECTOR_DIVISION_' . $b, 'fa-user-tie']);
                $bossId = (int)$pdo->lastInsertId();
                $bosses[] = $bossId;

                // Connect each Boss -> Maulik
                $pdo->prepare("INSERT INTO hierarchy (parent_id, child_id) VALUES (?, ?)")->execute([$maulikId, $bossId]);
            }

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

            // 4. Generate 500 Indian Stock Market Companies
            $indian500Companies = self::generate500IndianStockUniverse();

            $compStmt = $pdo->prepare("INSERT INTO companies (symbol, name, sector, price, change_pct, pe_ratio, roce, source_screener, source_tradingview) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            foreach ($indian500Companies as $c) {
                $screenerUrl = "https://www.screener.in/company/" . $c['symbol'] . "/consolidated/";
                $tvUrl = "https://www.tradingview.com/symbols/NSE-" . $c['symbol'] . "/";
                $compStmt->execute([$c['symbol'], $c['name'], $c['sector'], $c['price'], $c['change_pct'], $c['pe_ratio'], $c['roce'], $screenerUrl, $tvUrl]);
            }

            // 5. Create 100 Team Heads (Level 2 - 1 Team Head per 5 Company Analysts, 10 Team Heads per Boss)
            $teamHeads = [];
            for ($th = 1; $th <= 100; $th++) {
                $thCode = "EMP_TEAM_HEAD_" . $th;
                $thName = "Team Head " . $th . " (Cluster " . $th . ")";
                $thTitle = "Head of Sector Cluster " . $th;
                $stmt->execute([$thCode, $thName, $thTitle, 'TEAM_HEAD', 2, 'SECTOR_CLUSTER_' . $th, 'fa-user-shield']);
                $thId = (int)$pdo->lastInsertId();
                $teamHeads[] = $thId;

                // Connect Team Head -> Assigned Boss (10 Team Heads per Boss)
                $assignedBossId = $bosses[floor(($th - 1) / 10)];
                $pdo->prepare("INSERT INTO hierarchy (parent_id, child_id) VALUES (?, ?)")->execute([$assignedBossId, $thId]);
            }

            // 6. Create 500 Company Analysts (Level 1 - Exactly 1 Analyst per Company)
            // Exactly 5 Company Analysts report to each Team Head (500 analysts / 100 Team Heads = 5 per head)
            for ($i = 0; $i < count($indian500Companies); $i++) {
                $comp = $indian500Companies[$i];
                $empCode = "EMP_ANALYST_" . $comp['symbol'];
                $empName = "Analyst " . ($i + 1) . " (" . $comp['symbol'] . ")";
                $empTitle = "Equity Analyst - " . $comp['name'];
                $target = "NSE:" . $comp['symbol'];
                
                $stmt->execute([$empCode, $empName, $empTitle, 'COMPANY_ANALYST', 1, $target, 'fa-user-chart']);
                $analystId = (int)$pdo->lastInsertId();

                // Assign to Team Head: 5 analysts per Team Head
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

    /**
     * Generate 500 Indian Stock Market Listed Companies across 12 Major Sectors
     */
    private static function generate500IndianStockUniverse(): array {
        $sectors = [
            'Banking & Finance' => ['HDFCBANK', 'ICICIBANK', 'SBIN', 'AXISBANK', 'KOTAKBANK', 'INDUSINDBK', 'BANKBARODA', 'PNB', 'CANBK', 'IDFCFIRSTB', 'FEDERALBNK', 'BANDHANBNK', 'AUFAST', 'YESBANK', 'UNIONBANK', 'IOBC', 'MAHABANK', 'CENTRALBK', 'PSB', 'UCOBANK', 'BAJFINANCE', 'BAJAJFINSV', 'CHOLAFIN', 'SHRAMFIN', 'MUTHOOTFIN', 'MANAPPURAM', 'REC', 'PFC', 'LICHSGFIN', 'POONAWALLA', 'M&MFIN', 'L&TFH', 'ICICIGI', 'SBILIFE', 'HDFCLIFE', 'MAXHEALTH', 'AETHER', 'BSE', 'MCX', 'CDSL', 'CAMS', 'CREDITACC', 'HOMEFIRST', 'INDIAGRID', 'J&KBANK', 'KARURVYSYA', 'KALYANKJIL', 'MANBA', 'MANAPPURAM', 'MUTHOOTMF'],
            'IT & Software' => ['TCS', 'INFY', 'HCLTECH', 'TECHM', 'WIPRO', 'LTIM', 'PERSISTENT', 'COFORGE', 'MPHASIS', 'LTTS', 'TATAELXSI', 'KPITTECH', 'HAPPSTMNDS', 'SONACOMS', 'NEWGEN', 'BIRLASOFT', 'CYIENT', 'ZENSARTECH', 'INTELLECT', 'BSOFT', 'ECLERX', 'MASTEK', 'TANLA', 'ROUTE', 'NETWEB', 'RATEGAIN', 'DATAREPAT', 'CIGNITI', 'KPIT', 'NUCLEUS', 'RAMCOSYS', 'SASKEN', 'SONATA', 'SUBEX', 'TATACOMM', 'TEJASNET', 'ZENSAR', 'AFFLE', 'AGS', 'ALKYL', 'BBOX', 'CEINFO', 'DAC', 'DATAMATICS', 'EXPLEO', 'FIRSTSOURCE', 'KALYANI', 'LATENTVIEW', 'NAZARA', 'OFSS'],
            'Automotive & Components' => ['TATAMOTORS', 'MARUTI', 'M&M', 'EICHERMOT', 'HEROMOTOCO', 'BAJAJ-AUTO', 'TVSMOTOR', 'BHARATFORG', 'ASHOKLEY', 'MOTHERSON', 'BALKRISIND', 'MRF', 'APOLLOTYRE', 'CEATLTD', 'UNOMINDA', 'TIMKEN', 'CRAFTSMAN', 'SCHAEFFLER', 'BOSCHLTD', 'EXIDEIND', 'AMARAJA', 'JBMAUTO', 'FORCE', 'SONACOMS', 'MINDAIND', 'SUNDRMFAST', 'ENDURANCE', 'VARROC', 'GABRIEL', 'GREAVESCOT', 'PRICOLLTD', 'JAMNAAUTO', 'SUPRAJIT', 'SJS', 'SUBROS', 'SANSERA', 'RANEHOLD', 'SELAN', 'AUTOLINE', 'BANCOIND', 'FIEMIND', 'HERO', 'IFGL', 'LUMAXIND', 'LUMAXTECH', 'MAHSCOOTER', 'MUNJALAU', 'PITTIENG', 'RICOAUTO', 'TALBROROS'],
            'Pharmaceuticals & Healthcare' => ['SUNPHARMA', 'DRREDDY', 'CIPLA', 'DIVISLAB', 'APOLLOHOSP', 'MAXHEALTH', 'SYNGENE', 'LUPIN', 'AUROPHARMA', 'TORNTPHARM', 'ALKEM', 'MANKIND', 'LAURUSLABS', 'BIOCON', 'GRANULES', 'JBCHEPHARM', 'IPCALAB', 'GLENMARK', 'NATCOPHARM', 'ERIS', 'AJANTPHARM', 'GLAXO', 'ASTRAZEN', 'PFIZER', 'SANOFI', 'TORNTPHARM', 'ABBOTT', 'CAPLIPOINT', 'CENTUM', 'FDC', 'HEMIPROP', 'HIKAL', 'INDoco', 'KRISHNA', 'MARKSANS', 'MEDANTA', 'METROPOLIS', 'NEULANDLAB', 'PANAACEA', 'SHILPAMED', 'SOLARINDS', 'STAR', 'SUVENPHAR', 'THYROCARE', 'UNICHEMLAB', 'VIJAYA', 'WOCKPHARM', 'YATHARTH', 'ZEELEARN', 'ZYDUSLIFE'],
            'Energy, Oil & Gas' => ['RELIANCE', 'ONGC', 'BPCL', 'IOC', 'HPCL', 'GAIL', 'PETRONET', 'OIL', 'COALINDIA', 'NTPC', 'POWERGRID', 'ADANIGREEN', 'ADANIPOWER', 'TATAPOWER', 'NHPC', 'SJVN', 'SUZLON', 'TORNTPOWER', 'IEX', 'CESC', 'INOXWIND', 'JPPOWER', 'RPOWER', 'GUJGASLTD', 'IGL', 'MGL', 'GSPL', 'DEEPENERGY', 'HINDOILEX', 'MRPL', 'CHENNPETRO', 'SELAN', 'BORORENEW', 'PREMIERENE', 'ORIENTELEC', 'KEC', 'GENUSPOWER', 'HBLPOWER', 'KPIGREEN', 'WAAREE', 'WAAREE RENEW', 'WEIZMANIND', 'ENGINERSIN', 'KALPATPOWR', 'PGIL', 'PTC', 'RTNPOWER', 'SCHNEIDER', 'THERMAX', 'TRIVENI'],
            'FMCG & Consumer Goods' => ['ITC', 'NESTLEIND', 'BRITANNIA', 'TATACONSUM', 'HINDUNILVR', 'DABUR', 'MARICO', 'GODREJCP', 'VBL', 'COLPAL', 'EMAMILTD', 'JYOTHYLAB', 'RADICO', 'BIKAJI', 'HATSUN', 'ZYDUSWELL', 'AVANTIFEED', 'BATAINDIA', 'RELAXO', 'METROBRAND', 'DEVYANI', 'JUBLFOOD', 'SAPPHIRE', 'WESTLIFE', 'CHALET', 'INDIANHOTE', 'EIHOTEL', 'LEMONTREE', 'SPECIALITY', 'TAJGVK', 'WONDERLA', 'CAMPUS', 'LIBERTSHOE', 'MIRZAINT', 'PAGEIND', 'LUXIND', 'RUPA', 'VIPIND', 'SAFARI', 'KPRMILL', 'SPAL', 'TRIDENT', 'WELSPUNLIV', 'GOKEX', 'GARFIBRES', 'TCNSBRANDS', 'VEDANTFASH', 'GOCOLORS', 'MANYAVAR', 'SHAH'],
            'Metals & Mining' => ['TATASTEEL', 'JSWSTEEL', 'HINDALCO', 'COALINDIA', 'NMDC', 'VEDL', 'JINDALSTEL', 'NATIONALUM', 'HINDZINC', 'APLAPOLLO', 'JSL', 'HINDCOPPER', 'SAIL', 'MOIL', 'RATNAMANI', 'WELCORP', 'GALLANTT', 'GODAWARI', 'GPIL', 'KIOCL', 'MAITHANALL', 'MISHTANN', 'MISHRA DHATU', 'MUKANDLTD', 'ORISSAMINE', 'RAMASTEEL', 'SANDUR', 'SARDAEN', 'SHYAMMET', 'SUNFLAG', 'TATASTEELBSL', 'USHAMART', 'ELECTCAST', 'HINDCOMPOS', 'JINDALSAW', 'KIRLFERRO', 'MAHASTEEL', 'MANAKSIA', 'MANAKSTEEL', 'PENIND', 'PRAKASH', 'RATHI', 'SALASAR', 'SATHSANG', 'STEELXIND', 'SURYAROSHNI', 'TATACOPPER', 'TEXINFRA', 'UTTAMSTL', 'VARDHMAN'],
            'Infrastructure & Defense' => ['LT', 'ADANIPORTS', 'BEL', 'HAL', 'CGPOWER', 'ABB', 'SIEMENS', 'THERMAX', 'KEC', 'KALPATPOWR', 'CUMMINSIND', 'BHEL', 'SUZLON', 'MAZDOCK', 'GRSE', 'BDL', 'IRCTC', 'RVNL', 'IRFC', 'RAILTEL', 'RITES', 'IRCON', 'CONCOR', 'GATEWAY', 'VRLLOG', 'TCI', 'ALLCARGO', 'MAHLOG', 'BLUEDART', 'DELHIVERY', 'PARAS', 'ZEN-TECH', 'MTARTECH', 'DATAREPAT', 'DCXSYSTEMS', 'IDEAFORGE', 'DREAMFOLKS', 'PNCINFRA', 'KNRASTR', 'HGINFRA', 'HG', 'KNR', 'NCC', 'ITD', 'GMRINFRA', 'IRB', 'ASHOKA', 'JRAMESH', 'PATELENG', 'SIMPLEXINF'],
            'Chemicals & Fertilizers' => ['UPL', 'PIIND', 'SRF', 'DEEPAKNTR', 'ATUL', 'TATACHEM', 'GUJGASLTD', 'AARTIIND', 'NAVINFLUOR', 'ALKYLAMINES', 'BALAMINES', 'COROMANDEL', 'FACT', 'CHAMBLFERT', 'RCF', 'DEEPAKFERT', 'GNFC', 'GSFC', 'MFL', 'SPIC', 'NFL', 'ZUARI', 'MANALI', 'FOSCORP', 'SUMICHEM', 'DHANUKA', 'BAYER', 'BASF', 'FINEORG', 'CLEAN', 'AMIORG', 'NEOGEN', 'ROSSARI', 'GALAXY', 'SUDARSCHEM', 'CHEMCON', 'LAXMIORGAN', 'ANUPAM', 'TATVA', 'CHEMBOND', 'GHCL', 'IGPETRO', 'KOTYARK', 'SANGHI', 'TIRUMALCHM', 'VINOAT', 'YASHO', 'NOCIL', 'CAMLINFINE', 'HERANBA'],
            'Consumer Durables & Retail' => ['TITAN', 'TRENT', 'DMART', 'VOLTAS', 'BLUESTARCO', 'HAVELLS', 'POLYCAB', 'KEI', 'DIXON', 'AMBER', 'CROMPTON', 'WHIRLPOOL', 'VGUARD', 'SYMPHONY', 'ORIENTELEC', 'BAJAJELEC', 'IFBIND', 'HAWKINS', 'TTKPRESTIG', 'EUREKAFORB', 'BORORENEW', 'PGEL', 'EPACK', 'SURYODAY', 'V-MART', 'SPENCERS', 'SHOPPERS', 'CARTRADE', 'NYKAA', 'ZOMATO', 'SWIGGY', 'POLICYBZR', 'PAYTM', 'MOBIKWIK', 'INDAG', 'SHOPERSTOP', 'EMAMIREAL', 'JUSTDIAL', 'EASEMYTRIP', 'YATRA', 'MAPMYINDIA', 'INDOSTAR', 'CARBORUN', 'GREENPANEL', 'CENTURYPLY', 'GREENPLY', 'STYLAM', 'RUSHIL', 'DUROPLY', 'SHERATON'],
            'Real Estate & Building Materials' => ['ULTRACEMCO', 'GRASIM', 'ACC', 'AMBUJACEM', 'SHREECEM', 'DALBHARAT', 'ASIANPAINT', 'BERGEPAINT', 'KANSAINER', 'PIDILITIND', 'DLF', 'LODHA', 'GODREJPROP', 'OBEROIRLTY', 'PHOENIXLTD', 'BRIGADE', 'PRESTIGE', 'SOBHA', 'CENTURYPLY', 'SUPREMEIND', 'ASTRAL', 'FINPIPE', 'PRINCEPIPE', 'HEIDELBERG', 'JKCEMENT', 'BIRLACORPN', 'ORIENTCEM', 'SAGARSTEE', 'RAMCOCEM', 'STARCEMENT', 'SANGHIIND', 'NCLIND', 'DECCANCE', 'KCP', 'EVERESTIND', 'SHANKARA', 'SOMANYCER', 'KAJARIRACEM', 'CERA', 'GREENLAM', 'VYSYA', 'SURAJEST', 'NITESHEST', 'PURVA', 'MAHINDRALIF', 'SUNTECK', 'KOLTEPATIL', 'AJMERA', 'KEYSTONE', 'GANNON'],
            'Textiles & Agriculture' => ['PAGEIND', 'KPRMILL', 'SPAL', 'TRIDENT', 'WELSPUNLIV', 'GOKEX', 'GARFIBRES', 'TCNSBRANDS', 'VEDANTFASH', 'GOCOLORS', 'MANYAVAR', 'SHAH', 'RAYMOND', 'ARVIND', 'LUXIND', 'RUPA', 'FILATEX', 'NITI', 'SUTLEJTEX', 'CENTURYTEX', 'VARDHMAN', 'BANSWR', 'INDOCOUNT', 'GIMEX', 'RSWM', 'ALOKINDS', 'HIMATSEIDE', 'MONTECARLO', 'SANGAM', 'NAHARPOLY', 'NITIN', 'ZODIACLOTH', 'CANTABIL', 'BLACKROSE', 'PVP', 'PREMIER', 'BOMDYEING', 'KITEX', 'DOLLAR', 'RANE', 'AMITEX', 'BBL', 'DAMODAR', 'SINTEX', 'KUSH', 'RUBY', 'VALSON', 'SHREERAM', 'SPINNER', 'TEXMO']
        ];

        $companies = [];
        $uniqueSymbols = [];

        foreach ($sectors as $sectorName => $symbols) {
            foreach ($symbols as $sym) {
                if (isset($uniqueSymbols[$sym])) continue;
                $uniqueSymbols[$sym] = true;

                $price = round(mt_rand(450, 150000) / 10, 2);
                $changePct = round((mt_rand(-350, 450) / 100), 2);
                $pe = round(mt_rand(110, 850) / 10, 1);
                $roce = round(mt_rand(120, 450) / 10, 1);
                $name = self::getReadableCompanyName($sym, $sectorName);

                $companies[] = [
                    'symbol' => $sym,
                    'name' => $name,
                    'sector' => $sectorName,
                    'price' => $price,
                    'change_pct' => $changePct,
                    'pe_ratio' => $pe,
                    'roce' => $roce
                ];

                if (count($companies) >= 500) {
                    break 2;
                }
            }
        }

        // Fill remaining up to 500 if needed with generated series
        $idx = count($companies) + 1;
        while (count($companies) < 500) {
            $sym = "IND_STOCK_" . $idx;
            $companies[] = [
                'symbol' => $sym,
                'name' => "Indian Equity Enterprise " . $idx,
                'sector' => 'Banking & Finance',
                'price' => round(mt_rand(1500, 85000) / 10, 2),
                'change_pct' => round(mt_rand(-200, 300) / 100, 2),
                'pe_ratio' => 22.5,
                'roce' => 19.8
            ];
            $idx++;
        }

        return $companies;
    }

    private static function getReadableCompanyName(string $sym, string $sector): string {
        $map = [
            'HDFCBANK' => 'HDFC Bank Ltd',
            'ICICIBANK' => 'ICICI Bank Ltd',
            'SBIN' => 'State Bank of India',
            'AXISBANK' => 'Axis Bank Ltd',
            'KOTAKBANK' => 'Kotak Mahindra Bank',
            'INDUSINDBK' => 'IndusInd Bank Ltd',
            'TCS' => 'Tata Consultancy Services',
            'INFY' => 'Infosys Ltd',
            'HCLTECH' => 'HCL Technologies Ltd',
            'TECHM' => 'Tech Mahindra Ltd',
            'WIPRO' => 'Wipro Ltd',
            'LTIM' => 'LTIMindtree Ltd',
            'TATAMOTORS' => 'Tata Motors Ltd',
            'MARUTI' => 'Maruti Suzuki India Ltd',
            'M&M' => 'Mahindra & Mahindra Ltd',
            'EICHERMOT' => 'Eicher Motors Ltd',
            'HEROMOTOCO' => 'Hero MotoCorp Ltd',
            'BAJAJ-AUTO' => 'Bajaj Auto Ltd',
            'SUNPHARMA' => 'Sun Pharmaceutical Ltd',
            'DRREDDY' => 'Dr Reddys Laboratories',
            'CIPLA' => 'Cipla Ltd',
            'DIVISLAB' => 'Divis Laboratories Ltd',
            'RELIANCE' => 'Reliance Industries Ltd',
            'ONGC' => 'Oil & Natural Gas Corp',
            'BPCL' => 'Bharat Petroleum Corp',
            'IOC' => 'Indian Oil Corp',
            'NTPC' => 'NTPC Ltd',
            'POWERGRID' => 'Power Grid Corp of India',
            'ITC' => 'ITC Ltd',
            'NESTLEIND' => 'Nestle India Ltd',
            'BRITANNIA' => 'Britannia Industries Ltd',
            'TATACONSUM' => 'Tata Consumer Products',
            'TATASTEEL' => 'Tata Steel Ltd',
            'JSWSTEEL' => 'JSW Steel Ltd',
            'HINDALCO' => 'Hindalco Industries Ltd',
            'COALINDIA' => 'Coal India Ltd',
            'LT' => 'Larsen & Toubro Ltd',
            'ADANIPORTS' => 'Adani Ports & SEZ',
            'BEL' => 'Bharat Electronics Ltd',
            'HAL' => 'Hindustan Aeronautics Ltd',
            'TITAN' => 'Titan Company Ltd',
            'TRENT' => 'Trent Ltd (Westside)',
            'ULTRACEMCO' => 'UltraTech Cement Ltd',
            'GRASIM' => 'Grasim Industries Ltd',
            'ASIANPAINT' => 'Asian Paints Ltd',
            'DLF' => 'DLF Ltd'
        ];

        if (isset($map[$sym])) {
            return $map[$sym];
        }

        return ucwords(strtolower(str_replace('_', ' ', $sym))) . " Ltd";
    }
}
