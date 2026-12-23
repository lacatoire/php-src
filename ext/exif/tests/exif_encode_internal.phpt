--TEST--
An empty exif.encode_jis means the internal encoding
--EXTENSIONS--
exif
mbstring
--INI--
exif.encode_jis=
internal_encoding=UTF-8
--FILE--
<?php
$comment = "JIS\0\0\0\0\0\x1b\x24BF|K\\\x1b(B"; // two kanji, exif.encode_jis is empty by default
$tiff = "II*\0" . pack("VvvvVVV", 8, 1, 0x9286, 7, strlen($comment), 26, 0) . $comment;
$file = "data://image/tiff;base64," . base64_encode($tiff);
echo mb_internal_encoding(), " ", bin2hex(exif_read_data($file)["COMPUTED"]["UserComment"]), "\n";
ini_set("exif.encode_jis", "UTF-8");
echo mb_internal_encoding(), " ", bin2hex(exif_read_data($file)["COMPUTED"]["UserComment"]), "\n";
?>
--EXPECT--
UTF-8 e697a5e69cac
UTF-8 e697a5e69cac
