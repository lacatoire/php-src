--TEST--
exif_thumbnail() does not return the size of a SubIFD that is not the thumbnail
--EXTENSIONS--
exif
--FILE--
<?php
$jpeg = hex2bin("ffd8ffc00011080010002003011100021100031100ffd9");
$tiff = "II*\0" . pack("VvvvVVV", 8, 1, 0x14A, 4, 1, 26, 68)
    // SubIFD: a tiled image, 7000x4000
    . pack("vvvVVvvVVvvVVV", 3, 256, 4, 1, 7000, 257, 4, 1, 4000, 324, 4, 1, 200, 0)
    // next directory: a JPEG thumbnail, 32x16
    . pack("vvvVVvvVVV", 2, 0x201, 4, 1, 98, 0x202, 4, 1, strlen($jpeg), 0) . $jpeg;

$thumbnail = exif_thumbnail("data://image/tiff;base64," . base64_encode($tiff), $width, $height);
echo $width, "x", $height, "\n";
echo implode("x", array_slice(getimagesizefromstring($thumbnail), 0, 2)), "\n";
?>
--EXPECT--
32x16
32x16
