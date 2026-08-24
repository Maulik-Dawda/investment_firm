<?php
// Configuration File for Investment Firm 24/7 Virtual Office

define('APP_NAME', 'Maulik Capital & AI Investment Firm');
define('APP_ROOT', __DIR__);
define('DB_PATH', APP_ROOT . '/database/investment_firm.sqlite');
define('TARGET_PROBABILITY', 0.95);

// Set timezone
date_default_timezone_set('Asia/Kolkata');

// Error handling
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Helper function for JSON response
function jsonResponse($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}
