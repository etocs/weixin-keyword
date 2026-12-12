<?php
require_once __DIR__ . '/config.php';
requireAdminPost();

$keyword = is_string($_POST['keyword'] ?? null) ? trim($_POST['keyword']) : '';
$content = is_string($_POST['content'] ?? null) ? trim($_POST['content']) : '';
if ($keyword === '' || $content === '') {
    http_response_code(422);
    exit('关键词和内容均不能为空');
}

try {
    $conn = openDatabase();
    $stmt = $conn->prepare('INSERT INTO keywords (keyword, content) VALUES (?, ?)');
    $stmt->bind_param('ss', $keyword, $content);
    $stmt->execute();
    header('Location: admin.php', true, 303);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('添加失败，请检查关键词是否重复或联系管理员');
}
