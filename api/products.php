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

$status = 'published';
$whereClause = "WHERE status = '$status'";
$params = [];

$search = trim($_GET['search'] ?? '');
if ($search) {
    $whereClause .= " AND (title LIKE ? OR description LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$order = 'title ASC';
$products = fetchAll("SELECT id, title, slug, description, price, image, whatsapp_url, status, created_at FROM products $whereClause ORDER BY $order", $params);

$placeholderSvg = 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300" viewBox="0 0 400 300"><rect width="400" height="300" fill="#F7F9FA"/><text x="200" y="150" font-family="Arial, sans-serif" font-size="16" fill="#5B6B74" text-anchor="middle">No Image</text></svg>');

$formatted = array_map(function($p) use ($placeholderSvg) {
    $p['image_url'] = $p['image']
        ? BASE_URL . 'uploads/' . $p['image']
        : $placeholderSvg;
    return $p;
}, $products);

echo json_encode(['success' => true, 'data' => $formatted, 'count' => count($formatted)]);
