<?php

// --- Database credentials -----------------------------------------------
// Edit these for your host (e.g. Truehost), or set them via environment
// variables: DB_HOST, DB_NAME, DB_USER, DB_PASS.
define('DB_HOST', getenv('DB_HOST') !== false ? getenv('DB_HOST') : 'localhost');
define('DB_NAME', getenv('DB_NAME') !== false ? getenv('DB_NAME') : 'rmwugypy_unique_cooling_experts');
define('DB_USER', getenv('DB_USER') !== false ? getenv('DB_USER') : 'rmwugypy_uce_wp');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : 'Cooling@2026');
define('DB_CHARSET', 'utf8mb4');

// --- Auto-detect the site base URL & path (works on any host) -----------
function uceDetectBase() {
    $https = (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);
    $protocol = $https ? 'https://' : 'http://';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $rootDir = dirname(__DIR__); // project root, e.g. /cold-room
    $docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? realpath(rtrim($_SERVER['DOCUMENT_ROOT'], '/\\')) : false;
    $realRoot = realpath($rootDir);
    $rel = '';
    if ($docRoot && $realRoot && strpos($realRoot, $docRoot) === 0) {
        $rel = substr($realRoot, strlen($docRoot));
    } else {
        $rel = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/');
    }
    $rel = str_replace('\\', '/', $rel);
    $basePath = '/' . ltrim($rel, '/') . '/';
    if ($basePath === '//') {
        $basePath = '/';
    }
    return [$protocol . $host . $basePath, $basePath];
}
list($_UCE_BASE_URL, $_UCE_BASE_PATH) = uceDetectBase();
define('BASE_URL', $_UCE_BASE_URL);
define('BASE_PATH', $_UCE_BASE_PATH);

define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('UPLOAD_URL', BASE_URL . 'uploads/');

define('SHOP_PER_PAGE', 10);

// --- Session (start once, secure cookies for shared hosting) ------------
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function getDB() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        } catch (PDOException $e) {
            die('Database connection failed: ' . $e->getMessage());
        }
    }
    return $pdo;
}

function query($sql, $params = []) {
    $stmt = getDB()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function fetchAll($sql, $params = []) {
    return query($sql, $params)->fetchAll();
}

function fetchOne($sql, $params = []) {
    return query($sql, $params)->fetch();
}

function insert($table, $data) {
    $cols = implode(', ', array_keys($data));
    $placeholders = ':' . implode(', :', array_keys($data));
    $sql = "INSERT INTO $table ($cols) VALUES ($placeholders)";
    $stmt = query($sql, $data);
    return getDB()->lastInsertId();
}

function update($table, $data, $where) {
    $set = [];
    foreach ($data as $col => $val) {
        $set[] = "$col = :$col";
    }
    $setClause = implode(', ', $set);
    $whereClause = [];
    foreach ($where as $col => $val) {
        $whereClause[] = "$col = :where_$col";
    }
    $whereStr = implode(' AND ', $whereClause);
    $sql = "UPDATE $table SET $setClause WHERE $whereStr";
    $params = $data;
    foreach ($where as $col => $val) {
        $params[":where_$col"] = $val;
    }
    return query($sql, $params)->rowCount();
}

function delete($table, $where) {
    $whereClause = [];
    foreach ($where as $col => $val) {
        $whereClause[] = "$col = :$col";
    }
    $whereStr = implode(' AND ', $whereClause);
    $sql = "DELETE FROM $table WHERE $whereStr";
    return query($sql, $where)->rowCount();
}

function setSetting($key, $value) {
    $exists = fetchOne("SELECT id FROM settings WHERE setting_key = ?", [$key]);
    if ($exists) {
        update('settings', ['setting_value' => $value], ['setting_key' => $key]);
    } else {
        insert('settings', ['setting_key' => $key, 'setting_value' => $value]);
    }
}

function intlPhone($phone) {
    $p = preg_replace('/\D/', '', $phone);
    if ($p === '') {
        return '';
    }
    if (strpos($p, '0') === 0) {
        $p = substr($p, 1);
    }
    if (strpos($p, '254') === 0) {
        return $p;
    }
    return '254' . $p;
}

function whatsappUrl($phone, $text = '') {
    $url = 'https://wa.me/' . intlPhone($phone);
    if ($text !== '') {
        $url .= '?text=' . rawurlencode($text);
    }
    return $url;
}

function getSetting($key, $default = '') {
    $result = fetchOne("SELECT setting_value FROM settings WHERE setting_key = ?", [$key]);
    return $result ? $result['setting_value'] : $default;
}

function getAllSettings() {
    $rows = fetchAll("SELECT setting_key, setting_value FROM settings");
    $settings = [];
    foreach ($rows as $row) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
    return $settings;
}

function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = trim($text, '-');
    $text = strtolower($text);
    return $text ?: '-';
}

function uploadImage($file, $folder = '') {
    if (!isset($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    $uploadDir = UPLOAD_DIR . $folder;
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($ext, $allowed)) {
        return false;
    }
    $filename = uniqid() . '.' . $ext;
    $dest = $uploadDir . $filename;
    if (move_uploaded_file($file['tmp_name'], $dest)) {
        return $folder . $filename;
    }
    return false;
}

function escape($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
