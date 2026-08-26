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

$placeholderSvg = 'data:image/svg+xml;base64,' . base64_encode('<svg xmlns="http://www.w3.org/2000/svg" width="400" height="300" viewBox="0 0 400 300"><rect width="400" height="300" fill="#F7F9FA"/><text x="200" y="150" font-family="Arial, sans-serif" font-size="16" fill="#5B6B74" text-anchor="middle">No Image</text></svg>');

$categoryFilter = trim($_GET['category'] ?? '');

$where = "WHERE gi.status = 'published'";
$params = [];
if ($categoryFilter !== '') {
    $where .= " AND c.slug = ?";
    $params[] = $categoryFilter;
}

$sql = "SELECT c.id AS category_id, c.name AS category_name, c.slug AS category_slug,
               gi.id, gi.title, gi.image, gi.description, gi.sort_order, gi.created_at
        FROM gallery_categories c
        INNER JOIN gallery_images gi ON gi.category_id = c.id
        $where
        ORDER BY c.sort_order ASC, c.name ASC, gi.sort_order ASC, gi.id DESC";

$rows = fetchAll($sql, $params);

$groups = [];
foreach ($rows as $row) {
    $key = $row['category_slug'];
    if (!isset($groups[$key])) {
        $groups[$key] = [
            'id' => (int)$row['category_id'],
            'name' => $row['category_name'],
            'slug' => $row['category_slug'],
            'images' => [],
        ];
    }
    $imageFile = $row['image'];
    $imageUrl = $imageFile
        ? (strpos($imageFile, 'http') === 0 ? $imageFile : BASE_URL . 'uploads/' . $imageFile)
        : $placeholderSvg;
    $groups[$key]['images'][] = [
        'id' => (int)$row['id'],
        'title' => $row['title'],
        'description' => $row['description'],
        'image' => $imageFile,
        'image_url' => $imageUrl,
        'sort_order' => (int)$row['sort_order'],
    ];
}

// Also expose category list (all published categories that have images)
$categories = array_values($groups);

echo json_encode([
    'success' => true,
    'categories' => $categories,
    'count' => count($rows),
]);
