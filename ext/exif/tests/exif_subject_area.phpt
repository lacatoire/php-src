--TEST--
Tags SubjectArea and SubjectLocation have their own name
--EXTENSIONS--
exif
--FILE--
<?php
$exif = "Exif\0\0II*\0" . pack("VvvvVVV", 8, 1, 0x8769, 4, 1, 26, 0)
    . pack("vvvVVvvVvvVv4", 2, 0x9214, 3, 4, 56, 0xA214, 3, 2, 100, 200, 0, 10, 20, 30, 40);
$jpeg = "\xFF\xD8\xFF\xE1" . pack("n", strlen($exif) + 2) . $exif . "\xFF\xDA\x00\x02\xFF\xD9";
var_dump(exif_tagname(0x9214), exif_tagname(0xA214));
echo json_encode(exif_read_data("data://image/jpeg;base64," . base64_encode($jpeg), null, true)["EXIF"]), "\n";
?>
--EXPECT--
string(11) "SubjectArea"
string(15) "SubjectLocation"
{"SubjectArea":[10,20,30,40],"SubjectLocation":[100,200]}
