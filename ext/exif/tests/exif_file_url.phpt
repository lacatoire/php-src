--TEST--
exif_read_data() accepts file:// URLs
--EXTENSIONS--
exif
--FILE--
<?php
$file = __DIR__ . '/exif_file_url.tif';
file_put_contents($file, "II*\0" . pack("VvvvVVV", 8, 1, 0x0112, 3, 1, 1, 0));
$data = exif_read_data("file://$file");
var_dump($data["Orientation"], $data["FileName"], $data["FileSize"]);

chdir(__DIR__);
$handle = fopen('exif_file_url.tif', 'rb');
chdir('..');
var_dump(exif_read_data($handle)["Orientation"]);
?>
--CLEAN--
<?php
unlink(__DIR__ . '/exif_file_url.tif');
?>
--EXPECT--
int(1)
string(17) "exif_file_url.tif"
int(26)
int(1)
