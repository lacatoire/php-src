--TEST--
FLOAT and DOUBLE tags follow the byte order of the file
--EXTENSIONS--
exif
--FILE--
<?php
foreach (["MM\0*" . pack("NnnnNGN", 8, 1, 0x829D, 11, 1, 2.5, 0), "II*\0" . pack("VvvvVgV", 8, 1, 0x829D, 11, 1, 2.5, 0),
    "MM\0*" . pack("NnnnNNNE", 8, 1, 0x829D, 12, 1, 26, 0, 2.5)] as $tiff) {
    $data = exif_read_data("data://image/tiff;base64," . base64_encode($tiff));
    var_dump($data["FNumber"], $data["COMPUTED"]["ApertureFNumber"]);
}
?>
--EXPECT--
float(2.5)
string(5) "f/2.5"
float(2.5)
string(5) "f/2.5"
float(2.5)
string(5) "f/2.5"
