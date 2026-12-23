--TEST--
exif_thumbnail() returns the type of a little-endian TIFF thumbnail
--EXTENSIONS--
exif
--FILE--
<?php
$tiff = "II*\0" . pack('V', 8) . pack('v', 0) . pack('V', 14) . pack('v', 9);
foreach ([0x100 => 2, 0x101 => 1, 0x102 => 8, 0x103 => 1, 0x106 => 1, 0x111 => 128, 0x115 => 1, 0x116 => 1, 0x117 => 2] as $tag => $value) {
    $tiff .= pack('vvVV', $tag, 4, 1, $value);
}
$tiff .= pack('V', 0) . "\x40\x80";
$jpeg = "\xFF\xD8\xFF\xE1" . pack('n', strlen($tiff) + 8) . "Exif\0\0" . $tiff . "\xFF\xDA\0\x02\xFF\xD9";

$thumbnail = exif_thumbnail('data:image/jpeg;base64,' . base64_encode($jpeg), $width, $height, $type);
var_dump(substr($thumbnail, 0, 2));
var_dump(getimagesizefromstring($thumbnail)[2] === IMAGETYPE_TIFF_II);
var_dump($type === IMAGETYPE_TIFF_II, $type === IMAGETYPE_TIFF_MM);
?>
--EXPECT--
string(2) "II"
bool(true)
bool(true)
bool(false)
