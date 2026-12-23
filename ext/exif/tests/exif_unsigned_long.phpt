--TEST--
Unsigned LONG values above 2147483647
--EXTENSIONS--
exif
--SKIPIF--
<?php
if (PHP_INT_SIZE < 8) die('skip 64-bit only');
?>
--FILE--
<?php
$tiff = "II*\0" . pack("VvvvVVV", 8, 1, 0x9211, 4, 1, 3000000000, 0); // ImageNumber, LONG
$data = exif_read_data("data://image/tiff;base64," . base64_encode($tiff));
var_dump($data["ImageNumber"]);
?>
--EXPECT--
int(3000000000)
