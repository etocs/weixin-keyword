<?php
require_once __DIR__ . '/config.php';
requireAdminPost();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$keyword = is_string($_POST['keyword'] ?? null) ? trim($_POST['keyword']) : '';
$content = is_string($_POST['content'] ?? null) ? trim($_POST['content']) : '';
if (!$id || $keyword === '' || $content === '') {
    http_response_code(422);
    exit('请填写完整的关键词和内容');
}
try {
    $conn = openDatabase();
    $stmt = $conn->prepare('UPDATE keywords SET keyword=?, content=? WHERE id=?');
    $stmt->bind_param('ssi', $keyword, $content, $id);
    $stmt->execute();
    header('Location: admin.php', true, 303);
} catch (mysqli_sql_exception $e) {
    http_response_code(500);
    exit('保存失败，请联系管理员');
}
