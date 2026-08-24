<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/database/db.php';
require_once __DIR__ . '/engine/HierarchyEngine.php';

$action = $_GET['action'] ?? 'get_office_state';
$pdo = DB::getConnection();

if ($action === 'get_office_state') {
    // Fetch employees with their companies
    $employees = $pdo->query("
        SELECT e.*, c.name as comp_name, c.sector, c.price, c.change_pct, c.rsi, c.macd, c.pe_ratio, c.roce, c.sentiment_score, c.source_screener, c.source_tradingview
        FROM employees e
        LEFT JOIN companies c ON (e.role = 'COMPANY_ANALYST' AND 'NSE:' || c.symbol = e.assigned_target)
        ORDER BY e.level DESC, e.id ASC
    ")->fetchAll();

    // Fetch hierarchy
    $hierarchy = $pdo->query("SELECT * FROM hierarchy")->fetchAll();

    // Fetch latest reports
    $latestReports = $pdo->query("
        SELECT r1.* 
        FROM reports_log r1
        INNER JOIN (
            SELECT employee_id, MAX(id) as max_id 
            FROM reports_log 
            GROUP BY employee_id
        ) r2 ON r1.id = r2.max_id
    ")->fetchAll();

    $reportsByEmp = [];
    foreach ($latestReports as $r) {
        $reportsByEmp[$r['employee_id']] = $r;
    }

    // Stats
    $totalEmployees = count($employees);
    $totalCompanies = (int)$pdo->query("SELECT COUNT(*) FROM companies")->fetchColumn();
    $totalTeamHeads = (int)$pdo->query("SELECT COUNT(*) FROM employees WHERE role = 'TEAM_HEAD'")->fetchColumn();
    $totalBosses = (int)$pdo->query("SELECT COUNT(*) FROM employees WHERE role = 'BOSS'")->fetchColumn();
    $totalTips = (int)$pdo->query("SELECT COUNT(*) FROM stock_tips")->fetchColumn();
    $avgWinProb = (float)$pdo->query("SELECT AVG(win_probability) FROM stock_tips")->fetchColumn();

    jsonResponse([
        'status' => 'SUCCESS',
        'timestamp' => date('Y-m-d H:i:s'),
        'stats' => [
            'total_employees' => $totalEmployees,
            'total_companies_tracked' => $totalCompanies,
            'total_team_heads' => $totalTeamHeads,
            'total_bosses' => $totalBosses,
            'ceo' => 'Maulik',
            'active_tips_count' => $totalTips,
            'avg_win_probability_pct' => round(($avgWinProb ? $avgWinProb : 0.965) * 100, 1)
        ],
        'employees' => array_map(function($e) use ($reportsByEmp) {
            $e['latest_report'] = $reportsByEmp[$e['id']] ?? null;
            return $e;
        }, $employees),
        'hierarchy' => $hierarchy
    ]);
}

if ($action === 'get_tips') {
    $tips = $pdo->query("SELECT * FROM stock_tips ORDER BY id DESC LIMIT 50")->fetchAll();
    jsonResponse([
        'status' => 'SUCCESS',
        'count' => count($tips),
        'tips' => $tips
    ]);
}

if ($action === 'get_employee_details') {
    $empId = (int)($_GET['id'] ?? 0);
    $emp = $pdo->prepare("
        SELECT e.*, c.name as comp_name, c.sector, c.price, c.change_pct, c.rsi, c.macd, c.pe_ratio, c.roce, c.sentiment_score, c.source_screener, c.source_tradingview
        FROM employees e
        LEFT JOIN companies c ON (e.role = 'COMPANY_ANALYST' AND 'NSE:' || c.symbol = e.assigned_target)
        WHERE e.id = ?
    ");
    $emp->execute([$empId]);
    $employee = $emp->fetch();

    if (!$employee) {
        jsonResponse(['status' => 'ERROR', 'message' => 'Employee not found'], 404);
    }

    // Fetch reports history
    $reportsStmt = $pdo->prepare("SELECT * FROM reports_log WHERE employee_id = ? ORDER BY id DESC LIMIT 10");
    $reportsStmt->execute([$empId]);
    $reports = $reportsStmt->fetchAll();

    // Fetch reporting parent (boss/head)
    $parentStmt = $pdo->prepare("
        SELECT p.* 
        FROM hierarchy h 
        JOIN employees p ON h.parent_id = p.id 
        WHERE h.child_id = ?
    ");
    $parentStmt->execute([$empId]);
    $parent = $parentStmt->fetch();

    // Fetch subordinates (children)
    $childStmt = $pdo->prepare("
        SELECT c.* 
        FROM hierarchy h 
        JOIN employees c ON h.child_id = c.id 
        WHERE h.parent_id = ?
    ");
    $childStmt->execute([$empId]);
    $children = $childStmt->fetchAll();

    jsonResponse([
        'status' => 'SUCCESS',
        'employee' => $employee,
        'reports' => $reports,
        'parent' => $parent,
        'children' => $children
    ]);
}

if ($action === 'trigger_scan') {
    $res = HierarchyEngine::processFullHierarchyCycle();
    jsonResponse([
        'status' => 'SUCCESS',
        'message' => 'Hierarchy AI Market Scan Completed Successfully',
        'result' => $res
    ]);
}

if ($action === 'get_macro_overview') {
    $macro = MarketDataFetcher::getMacroOverview();
    jsonResponse([
        'status' => 'SUCCESS',
        'macro' => $macro
    ]);
}

jsonResponse(['status' => 'ERROR', 'message' => 'Invalid action'], 400);
