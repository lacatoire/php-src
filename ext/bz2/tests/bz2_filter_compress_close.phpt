--TEST--
bzip2.compress with data that comes with the closing flag
--EXTENSIONS--
bz2
--FILE--
<?php
var_dump(bzdecompress(file_get_contents('php://filter/read=bzip2.compress/resource=data:,hello')));
$file = __DIR__ . '/bz2_filter_compress_close.bz2';
$data = random_bytes(10000);
file_put_contents("php://filter/write=convert.base64-encode|bzip2.compress/resource=$file", $data);
var_dump(bzdecompress(file_get_contents($file)) === base64_encode($data));

$handle = fopen($file, 'w');
stream_filter_append($handle, 'zlib.deflate', STREAM_FILTER_WRITE);
stream_filter_append($handle, 'bzip2.compress', STREAM_FILTER_WRITE);
fwrite($handle, $data);
fflush($handle);
fwrite($handle, 'end');
fclose($handle);
var_dump(gzinflate(bzdecompress(file_get_contents($file))) === $data . 'end');
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/bz2_filter_compress_close.bz2');
?>
--EXPECT--
string(5) "hello"
bool(true)
bool(true)
