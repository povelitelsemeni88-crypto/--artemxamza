<?php
// Подключение к MySQL в MAMP (стандартные порты: Apache 8888, MySQL 8889).
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '8889');
define('DB_NAME', 'artemxamza');
define('DB_USER', 'root');
define('DB_PASS', 'root');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pdo = null;
$db_error = null;
try {
    $dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    $db_error = $e->getMessage();
    error_log('[artemxamza database] ' . $e->getMessage());
}

function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function logged() { return !empty($_SESSION['user']); }
function admin() { return logged() && ($_SESSION['user']['role'] ?? '') === 'admin'; }
function csrf() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Ошибка проверки запроса. Обновите страницу.');
    }
}
function flash($message) { $_SESSION['flash'] = $message; }
function go($url) { header('Location: ' . $url); exit; }
