--TEST--
exif_read_data() on a JPEG with XMP but no EXIF
--EXTENSIONS--
exif
--FILE--
<?php
$segment = fn ($marker, $data) => "\xFF" . chr($marker) . pack("n", strlen($data) + 2) . $data;
$jpeg = "\xFF\xD8" . $segment(0xE1, "http://ns.adobe.com/xap/1.0/\0<x:xmpmeta/>")
    . $segment(0xC0, "\x08" . pack("nn", 1, 1) . "\x01\x01\x11\x00") . $segment(0xDA, "\x01\x01\x00\x00\x3F\x00") . "\x00\xFF\xD9";
$data = exif_read_data("data://image/jpeg;base64," . base64_encode($jpeg));
var_dump($data["COMPUTED"]["Width"]);
?>
--EXPECT--
int(1)
