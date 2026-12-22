--TEST--
ob_gzhandler(): two flushes in a row do not corrupt the output
--EXTENSIONS--
zlib
--ENV--
HTTP_ACCEPT_ENCODING=gzip
--FILE--
<?php
ob_start(function (string $buffer, int $phase) {
    static $output = '';
    $output .= $buffer;
    return $phase & PHP_OUTPUT_HANDLER_FINAL ? var_export(@gzdecode($output), true) : '';
});
ob_start('ob_gzhandler');
echo "hello\n";
ob_flush();
ob_flush();
echo "world\n";
?>
--EXPECT--
'hello
world
'
