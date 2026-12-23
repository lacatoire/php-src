--TEST--
The size of a TIFF is the one of its first directory
--EXTENSIONS--
exif
--FILE--
<?php
$ifd = fn ($width, $height, $next) => pack("vvvVVvvVVV", 2, 256, 4, 1, $width, 257, 4, 1, $height, $next);
$file = "data://image/tiff;base64," . base64_encode("II*\0" . pack("V", 8) . $ifd(100, 50, 38) . $ifd(10, 5, 0));
echo exif_read_data($file)["COMPUTED"]["html"], "\n";
echo getimagesize($file)[3], "\n";
?>
--EXPECT--
width="100" height="50"
width="100" height="50"
