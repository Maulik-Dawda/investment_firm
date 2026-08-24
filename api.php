<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/engine/HierarchyEngine.php';

$action = $_GET['action'] ?? 'get_office_state';

// Run live in-memory hierarchy cycle
$state = HierarchyEngine::processFullHierarchyCycle();

if ($action === 'get_office_state') {
    jsonResponse([
        'status' => 'SUCCESS',
        'timestamp' => $state['timestamp'],
        'stats' => $state['stats'],
        'employees' => $state['employees'],
        'hierarchy' => $state['hierarchy']
    ]);
}

if ($action === 'get_tips') {
    jsonResponse([
        'status' => 'SUCCESS',
        'count' => count($state['tips']),
        'tips' => $state['tips']
    ]);
}

if ($action === 'get_employee_details') {
    $empId = (int)($_GET['id'] ?? 0);
    $emp = null;
    foreach ($state['employees'] as $e) {
        if ((int)$e['id'] === $empId) {
            $emp = $e;
            break;
        }
    }

    if (!$emp) {
        jsonResponse(['status' => 'ERROR', 'message' => 'Employee not found'], 404);
    }

    // Find parent & children from hierarchy
    $parentId = null;
    $childIds = [];
    foreach ($state['hierarchy'] as $h) {
        if ($h['child_id'] === $empId) $parentId = $h['parent_id'];
        if ($h['parent_id'] === $empId) $childIds[] = $h['child_id'];
    }

    $parent = null;
    $children = [];
    foreach ($state['employees'] as $e) {
        if ($e['id'] === $parentId) $parent = $e;
        if (in_array($e['id'], $childIds)) $children[] = $e;
    }

    $sampleReport = [
        [
            'id' => 1,
            'employee_id' => $empId,
            'timestamp' => date('Y-m-d H:i:s'),
            'ml_score' => 0.94,
            'summary' => "Live stream active for {$emp['name']} [{$emp['assigned_target']}]. Technical indicators & news feeds synced live."
        ]
    ];

    jsonResponse([
        'status' => 'SUCCESS',
        'employee' => $emp,
        'reports' => $sampleReport,
        'parent' => $parent,
        'children' => $children
    ]);
}

if ($action === 'trigger_scan') {
    jsonResponse([
        'status' => 'SUCCESS',
        'message' => 'Live AI Hierarchy Market Scan Completed (Database-Free In-Memory Stream)',
        'result' => $state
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
