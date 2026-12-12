<?php
// 开启输出缓冲
ob_start();

// 会话安全配置
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 86400,       // 24小时有效期
        'path' => '/',
        'secure' => true,          // 启用HTTPS时设置为true
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    session_start();
}

// 安全头设置
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');

// 数据库配置
define('DB_HOST', getenv('DB_HOST'));
define('DB_USER', getenv('DB_USER'));
define('DB_PASSWORD', getenv('DB_PASSWORD'));
define('DB_NAME', getenv('DB_NAME'));

foreach ([DB_HOST, DB_USER, DB_PASSWORD, DB_NAME] as $value) {
    if ($value === false || $value === '') {
        http_response_code(503);
        exit('请先配置数据库环境变量');
    }
}
unset($value);

// 应用常量
define('IN_APP', true);

// 会话有效期检查（30分钟）
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1800)) {
    session_unset();
    session_destroy();
    header("Location: login.php?expired=1");
    exit();
}
$_SESSION['last_activity'] = time();

function requireAdmin() {
    if (($_SESSION['logged_in'] ?? null) !== true) {
        header('Location: login.php');
        exit;
    }
}

function csrfToken() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function requireAdminPost() {
    requireAdmin();
    if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
        header('Allow: POST');
        http_response_code(405);
        exit('仅接受表单提交');
    }
    if (!is_string($_POST['csrf'] ?? null) || !hash_equals(csrfToken(), $_POST['csrf'])) {
        http_response_code(403);
        exit('表单已过期，请刷新页面');
    }
}

function openDatabase() {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $db = new mysqli(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);
    $db->set_charset('utf8mb4');
    return $db;
}
