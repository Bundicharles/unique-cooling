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

$slug = $_GET['slug'] ?? '';

if (!empty($slug)) {
    $product = fetchOne("SELECT id, title, slug, description, price, image, whatsapp_url, category_id, status, created_at FROM products WHERE slug = ? AND status = 'published'", [$slug]);

    if (!$product) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit;
    }

    $placeholderSvg = 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="600" height="400" viewBox="0 0 600 400"><rect width="600" height="400" fill="#F7F9FA"/><text x="300" y="200" font-family="Arial, sans-serif" font-size="18" fill="#5B6B74" text-anchor="middle">No Image</text></svg>');

    $product['image_url'] = $product['image']
        ? BASE_URL . 'uploads/' . $product['image']
        : $placeholderSvg;

    $phone = getSetting('phone_2', '0792621088');
    $product['whatsapp_url'] = $product['whatsapp_url']
        ?: whatsappUrl($phone, "Hello, I want to purchase: {$product['title']}");

    echo json_encode(['success' => true, 'data' => $product]);
    exit;
}

http_response_code(400);
echo json_encode(['success' => false, 'message' => 'Product slug is required']);
