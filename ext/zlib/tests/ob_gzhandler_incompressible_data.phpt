--TEST--
ob_gzhandler(): data that does not compress is not truncated
--EXTENSIONS--
zlib
--INI--
zlib.output_compression_level=1
--ENV--
HTTP_ACCEPT_ENCODING=gzip
--FILE--
<?php
mt_srand(1);
$data = '';
for ($i = 0; $i < 100000; $i++) {
    $data .= chr(mt_rand(0, 255));
}

ob_start(function (string $buffer, int $phase) use ($data) {
    static $output = '';
    $output .= $buffer;
    return $phase & PHP_OUTPUT_HANDLER_FINAL ? var_export(@gzdecode($output) === $data, true) : '';
});
ob_start('ob_gzhandler', 4096);
foreach (str_split($data, 5000) as $chunk) {
    echo $chunk;
}
?>
--EXPECT--
true
