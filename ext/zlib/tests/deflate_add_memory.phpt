--TEST--
deflate_add(): the result does not keep the memory of the output buffer
--EXTENSIONS--
zlib
--SKIPIF--
<?php
if (getenv("USE_ZEND_ALLOC") === "0") die("skip requires the Zend memory manager");
?>
--FILE--
<?php
$data = str_repeat('a', 1000000);

foreach ([ZLIB_SYNC_FLUSH, ZLIB_FINISH] as $flush_mode) {
    $context = deflate_init(ZLIB_ENCODING_RAW);
    $before = memory_get_usage();
    $result = deflate_add($context, $data, $flush_mode);
    var_dump(memory_get_usage() - $before < 10000);
    unset($context, $result);
}
?>
--EXPECT--
bool(true)
bool(true)
