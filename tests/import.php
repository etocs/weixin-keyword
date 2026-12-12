<?php
if (PHP_SAPI !== 'cli') exit;
require_once __DIR__ . '/../keyword_rows.php';
function checkRows($text, $expected) {
    $stream = fopen('php://temp', 'w+b');
    fwrite($stream, $text);
    rewind($stream);
    $rows = iterator_to_array(readKeywordRows($stream));
    fclose($stream);
    if ($rows !== $expected) {
        throw new RuntimeException('Unexpected parsed rows');
    }
}
checkRows('', []);
checkRows("缺内容\n,空词\n", [null, null]);
checkRows("\xEF\xBB\xBF\"时间\",\"周一,周三\"\r\n", [['时间', '周一,周三']]);
checkRows("称呼,你好,朋友\n0,0\n", [['称呼', '你好,朋友'], ['0', '0']]);
checkRows("标签,\"第一行\n第二行\"\n", [['标签', "第一行\n第二行"]]);
checkRows("test,bad\xFF\n", [null]);
echo "6 import checks passed\n";
