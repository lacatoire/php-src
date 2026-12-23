--TEST--
ExposureTime is computed from a negative ShutterSpeedValue
--EXTENSIONS--
exif
--FILE--
<?php
foreach ([[-1, 1], [1, -1]] as [$numerator, $denominator]) {
    $tiff = "II*\0" . pack("VvvvVVVVV", 8, 1, 0x9201, 10, 1, 26, 0, $numerator, $denominator); // ShutterSpeedValue
    $data = exif_read_data("data://image/tiff;base64," . base64_encode($tiff));
    var_dump($data["COMPUTED"]["ExposureTime"] ?? null);
}
?>
--EXPECT--
string(7) "2.000 s"
string(7) "2.000 s"
