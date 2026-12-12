<?php
// delete.php
// 包含配置文件
require_once __DIR__ . '/config.php';

requireAdminPost();

// 验证参数有效性
if (!is_string($_POST['id'] ?? null) || !ctype_digit($_POST['id'])) {
    die("非法请求：参数格式错误");
}

try {
    // 创建数据库连接
    $conn = openDatabase();
    if ($conn->connect_error) {
        throw new Exception("数据库连接失败: " . $conn->connect_error);
    }

    // 使用预处理语句防止SQL注入
    $stmt = $conn->prepare("DELETE FROM keywords WHERE id = ?");
    $stmt->bind_param("i", $_POST['id']);
    
    // 执行删除操作
    if ($stmt->execute()) {
        error_log(sprintf('Deleted keyword id=%d by user id=%d', $_POST['id'], $_SESSION['user_id']));
    } else {
        throw new Exception("删除失败: " . $stmt->error);
    }

    // 关闭连接
    $stmt->close();
    $conn->close();

    // 重定向回管理页面
    header("Location: admin.php");
    exit();

} catch (Exception $e) {
    // 错误处理
    error_log($e->getMessage());
    die("操作失败，请联系管理员");
}
?>

