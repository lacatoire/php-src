--TEST--
Closing the stream in an error handler during exif_read_data()
--EXTENSIONS--
exif
--FILE--
<?php
$tiff = "II*\0" . pack('V', 8) . pack('v', 1) . pack('vvVV', 0x010F, 2, 100, 0x7fffffff) . pack('V', 0);
$app1 = "Exif\0\0" . $tiff;
$jpeg = "\xFF\xD8\xFF\xE1" . pack('n', strlen($app1) + 2) . $app1 . "\xFF\xD9";

$handle = fopen('php://memory', 'w+');
fwrite($handle, $jpeg);

set_error_handler(function ($severity, $message) use ($handle) {
    if (is_resource($handle)) {
        fclose($handle);
    }
    echo $message, "\n";
});
exif_read_data($handle);
var_dump(is_resource($handle), fclose($handle));
?>
--EXPECTF--
%a
bool(true)
bool(true)
