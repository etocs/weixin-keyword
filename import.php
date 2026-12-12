<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/keyword_rows.php';
requireAdminPost();

$file = $_FILES['file'] ?? [];
if (($file['error'] ?? null) !== UPLOAD_ERR_OK || !is_string($file['tmp_name'] ?? null)
    || !is_uploaded_file($file['tmp_name']) || filesize($file['tmp_name']) > 500000
    || !is_string($file['name'] ?? null) || !preg_match('/\.(?:txt|csv)$/iD', $file['name'])) {
    http_response_code(400);
    exit('请上传不超过 500 KB 的文本或 CSV 文件');
}

$stream = fopen($file['tmp_name'], 'rb');
if (!$stream) {
    http_response_code(400);
    exit('无法读取文件');
}
$inserted = $skipped = 0;
try {
    $conn = openDatabase();
    $stmt = $conn->prepare('INSERT INTO keywords (keyword, content) VALUES (?, ?)');
    $stmt->bind_param('ss', $keyword, $content);
    $conn->begin_transaction();
    foreach (readKeywordRows($stream) as $row) {
        if ($row === null) {
            ++$skipped;
            continue;
        }
        [$keyword, $content] = $row;
        try {
            $stmt->execute();
            ++$inserted;
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() !== 1062) {
                throw $e;
            }
            ++$skipped;
        }
    }
    $conn->commit();
    $_SESSION['import_summary'] = compact('inserted', 'skipped');
    header('Location: admin.php', true, 303);
} catch (mysqli_sql_exception $e) {
    if (isset($conn)) $conn->rollback();
    http_response_code(500);
    echo '导入失败，请检查表结构与字符集';
} finally {
    fclose($stream);
}
