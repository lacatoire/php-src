--TEST--
The next IFD offset of the Interoperability directory is ignored
--EXTENSIONS--
exif
--FILE--
<?php
$thumb = hex2bin("ffd8ffc00011080010002003011100021100031100ffd9");
// the 4 bytes after one directory (its "next IFD" offset) are not a valid offset
foreach (["Exif" => [7, 0, 0], "GPS" => [0, 7, 0], "Interop" => [0, 0, 7]] as $name => [$exifNext, $gpsNext, $interopNext]) {
    $exif = "II*\0" . pack("V", 8)
        . pack("vvvVVvvVVV", 2, 0x8769, 4, 1, 38, 0x8825, 4, 1, 86, 104)
        . pack("vvvVVvvVVvvVVV", 3, 0xA002, 3, 1, 640, 0xA005, 4, 1, 80, 0xA402, 3, 1, 1, $exifNext << 16)
        . pack("vV", 0, $interopNext << 16)
        . pack("vvvVa4V", 1, 1, 2, 2, "N", $gpsNext << 16)
        . pack("vvvVVvvVVvvVVV", 3, 0x103, 3, 1, 6, 0x201, 4, 1, 146, 0x202, 4, 1, 23, 0) . $thumb;
    $jpeg = "\xFF\xD8\xFF\xE1" . pack("n", strlen($exif) + 8) . "Exif\0\0$exif\xFF\xDA\0\2\xFF\xD9";
    $uri = "data://image/jpeg;base64," . base64_encode($jpeg);
    $data = @exif_read_data($uri);
    echo $name, ": ", json_encode([
        "ExposureMode" => $data["ExposureMode"] ?? null,
        "GPSLatitudeRef" => $data["GPSLatitudeRef"] ?? null,
        "thumbnail" => strlen((string) @exif_thumbnail($uri)),
    ]), "\n";
}
?>
--EXPECT--
Exif: {"ExposureMode":1,"GPSLatitudeRef":"N","thumbnail":23}
GPS: {"ExposureMode":1,"GPSLatitudeRef":"N","thumbnail":23}
Interop: {"ExposureMode":1,"GPSLatitudeRef":"N","thumbnail":23}
