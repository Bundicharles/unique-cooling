<?php
require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$brands = fetchAll("SELECT id, name, sort_order FROM brands ORDER BY sort_order ASC, id ASC");

echo json_encode(['success' => true, 'data' => $brands, 'count' => count($brands)]);
