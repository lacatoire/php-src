--TEST--
An output callback closes the stream of fpassthru()
--FILE--
<?php
$handle = fopen('php://memory', 'w+');
fwrite($handle, str_repeat('a', 20000));
rewind($handle);
$results = [];
ob_start(function ($buffer) use ($handle, &$results) {
    if (!$results) {
        $results[] = @fclose($handle);
    }
    return '';
}, 1);
$length = fpassthru($handle);
ob_end_clean();
var_dump($length, $results[0], fclose($handle));
?>
--EXPECT--
int(20000)
bool(false)
bool(true)
