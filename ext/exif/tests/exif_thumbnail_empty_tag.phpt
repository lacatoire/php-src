--TEST--
exif_thumbnail() ignores an empty tag it does not use
--EXTENSIONS--
exif
--FILE--
<?php
$thumb = hex2bin("ffd8ffc00011080010002003011100021100031100ffd9");
foreach ([1, 0] as $count) {
    $exif = "II*\0" . pack("VvvvVVV", 8, 1, 0x112, 3, 1, 1, 26)
        // thumbnail directory: Make (ASCII, $count bytes), then offset and length of the thumbnail
        . pack("vvvVVvvVVvvVVV", 3, 0x10F, 2, $count, 0, 0x201, 4, 1, 68, 0x202, 4, 1, strlen($thumb), 0) . $thumb;
    $jpeg = "\xFF\xD8\xFF\xE1" . pack("n", strlen($exif) + 8) . "Exif\0\0$exif\xFF\xDA\0\2\xFF\xD9";
    var_dump(@exif_thumbnail("data://image/jpeg;base64," . base64_encode($jpeg)) === $thumb);
}
?>
--EXPECT--
bool(true)
bool(true)
