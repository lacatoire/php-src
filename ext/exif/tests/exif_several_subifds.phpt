--TEST--
exif_thumbnail() on a TIFF with several SubIFDs
--EXTENSIONS--
exif
--FILE--
<?php
$jpeg = hex2bin("ffd8ffc00011080010002003011100021100031100ffd9");
foreach ([1, 2] as $count) {
    $tiff = "II*\0" . pack("VvvvVVV", 8, 1, 0x14A, 4, $count, $count === 1 ? 70000 : 26, 0) . pack("VV", 70000, 70000);
    $subIfd = pack("vvvVVvvVVvvVVV", 3, 0x103, 4, 1, 6, 0x201, 4, 1, 70100, 0x202, 4, 1, strlen($jpeg), 0);
    $file = str_pad(str_pad($tiff, 70000, "\0") . $subIfd, 70100, "\0") . $jpeg;
    echo $count, " SubIFD: ", strlen((string) exif_thumbnail("data://image/tiff;base64," . base64_encode($file))), " bytes\n";
}
?>
--EXPECT--
1 SubIFD: 23 bytes
2 SubIFD: 23 bytes
