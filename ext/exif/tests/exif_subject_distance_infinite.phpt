--TEST--
An infinite SubjectDistance is reported as Infinite
--EXTENSIONS--
exif
--FILE--
<?php
$tiff = "II*\0" . pack("VvvvVVVVV", 8, 1, 0x9206, 5, 1, 26, 0, 0xFFFFFFFF, 1); // SubjectDistance
echo exif_read_data("data://image/tiff;base64," . base64_encode($tiff))["COMPUTED"]["FocusDistance"], "\n";
?>
--EXPECT--
Infinite
