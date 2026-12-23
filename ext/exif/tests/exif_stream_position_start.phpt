--TEST--
exif_read_data() and exif_thumbnail() restore a stream position of 0
--EXTENSIONS--
exif
--FILE--
<?php
$fp = fopen(__DIR__ . "/test2.jpg", "rb");
exif_read_data($fp);
var_dump(ftell($fp), strlen(stream_get_contents($fp)));
rewind($fp);
exif_thumbnail($fp);
var_dump(ftell($fp));
?>
--EXPECT--
int(0)
int(1240)
int(0)
