--TEST--
A Copyright padded with NUL bytes has no editor
--EXTENSIONS--
exif
--FILE--
<?php
$tiff = "II*\0" . pack("VvvvVVV", 8, 1, 0x8298, 2, 8, 26, 0) . "Bob\0\0\0\0\0"; // Copyright
$data = exif_read_data("data://image/tiff;base64," . base64_encode($tiff));
var_dump($data["COMPUTED"]["Copyright"], $data["COMPUTED"]["Copyright.Editor"] ?? null);
?>
--EXPECT--
string(3) "Bob"
NULL
