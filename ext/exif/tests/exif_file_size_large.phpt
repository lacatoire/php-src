--TEST--
FileSize of a file over 2 GB
--EXTENSIONS--
exif
--SKIPIF--
<?php
if (PHP_INT_SIZE < 8) die('skip 64-bit only');
if (PHP_OS_FAMILY === 'Windows') die('skip sparse files are not supported');
?>
--FILE--
<?php
$file = __DIR__ . '/exif_file_size_large.tif';
file_put_contents($file, "II*\0" . pack("VvvvVVV", 8, 1, 0x9201, 9, 1, -5, 0));
$handle = fopen($file, "r+");
ftruncate($handle, 3000000000);
touch($file, 3000000000);
$data = exif_read_data($file);
var_dump($data["FileSize"], $data["FileDateTime"], $data["ShutterSpeedValue"]);
?>
--CLEAN--
<?php
unlink(__DIR__ . '/exif_file_size_large.tif');
?>
--EXPECT--
int(3000000000)
int(3000000000)
int(-5)
