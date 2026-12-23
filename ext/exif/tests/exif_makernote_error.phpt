--TEST--
An error in a maker note does not lose the tags that follow
--EXTENSIONS--
exif
--FILE--
<?php
foreach (["MM" => ["n", "N"], "II" => ["v", "V"]] as $order => [$short, $long]) {
    $entry = fn ($tag, $type, $count, $value) => pack("$short$short$long", $tag, $type, $count) . $value;
    $tiff = $order . pack("$short$long", 42, 8)
        . pack($short, 3) . $entry(0x010F, 2, 6, pack($long, 50)) . $entry(0x8769, 4, 1, pack($long, 58))
        . $entry(0x8825, 4, 1, pack($long, 94)) . pack($long, 0) . "Canon\0\0\0"
        . pack($short, 1) . $entry(0x927C, 7, 18, pack($long, 76)) . pack($long, 0)
        . pack("vvvVVV", 1, 6, 2, 32, 60000, 0) // Canon note with an offset past the end
        . pack($short, 1) . $entry(1, 2, 2, "N\0\0\0") . pack($long, 0);
    $data = @exif_read_data("data://image/tiff;base64," . base64_encode($tiff));
    echo $order, ": ", json_encode($data["GPSLatitudeRef"] ?? $data), "\n";
}

foreach (["SONY DSC ", "SONY CAM "] as $signature) {
    $note = $signature . "\0\0\0" . pack("vvvVVV", 1, 0x0102, 4, 1, 7, 0) . str_repeat("\0", 60);
    $exif = "II*\0" . pack("Vv", 8, 3) . pack("vvVV", 0x010F, 2, 5, 50) . pack("vvVV", 0x8769, 4, 1, 58)
        . pack("vvVV", 0x8825, 4, 1, 88 + strlen($note)) . pack("V", 0) . "SONY\0\0\0\0"
        . pack("v", 2) . pack("vvVV", 0x927C, 7, strlen($note), 88) . pack("vvVV", 0xA002, 3, 1, 640) . pack("V", 0) . $note
        . pack("v", 1) . pack("vvVa4", 1, 2, 2, "N") . pack("V", 0);
    $jpeg = "\xFF\xD8\xFF\xE1" . pack("n", strlen($exif) + 8) . "Exif\0\0" . $exif . "\xFF\xDA\0\2\xFF\xD9";
    $data = @exif_read_data("data://image/jpeg;base64," . base64_encode($jpeg));
    echo $signature, json_encode([$data["ExifImageWidth"] ?? null, $data["GPSLatitudeRef"] ?? null]), "\n";
}
?>
--EXPECT--
MM: "N"
II: "N"
SONY DSC [640,"N"]
SONY CAM [640,"N"]
