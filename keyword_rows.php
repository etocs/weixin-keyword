<?php
// Accept the original keyword,reply format plus quoted CSV fields and UTF-8 BOM.
function readKeywordRows($stream) {
    if (fread($stream, 3) !== "\xEF\xBB\xBF") {
        rewind($stream);
    }
    while (($fields = fgetcsv($stream, 0, ',', '"', '')) !== false) {
        $keyword = trim((string)array_shift($fields));
        $reply = trim(implode(',', $fields));
        if ($keyword === '' || $reply === '' || !preg_match('//u', $keyword . $reply)
            || strpos($keyword . $reply, "\0") !== false) {
            yield null;
        } else {
            yield [$keyword, $reply];
        }
    }
}
