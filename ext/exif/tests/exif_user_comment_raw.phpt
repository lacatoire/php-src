--TEST--
An unconverted UserComment has no extra NUL byte
--EXTENSIONS--
exif
--FILE--
<?php
$comment = "JIS\0\0\0\0\0abc";
$tiff = "II*\0" . pack("VvvvVVV", 8, 1, 0x9286, 7, strlen($comment), 26, 0) . $comment;
$data = exif_read_data("data://image/tiff;base64," . base64_encode($tiff));
echo json_encode($data["COMPUTED"]["UserComment"]), "\n";
?>
--EXPECT--
"abc"
