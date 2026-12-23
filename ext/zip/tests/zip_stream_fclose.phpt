--TEST--
fclose() of a zip stream
--EXTENSIONS--
zip
--FILE--
<?php
$zip = new ZipArchive;
$zip->open(__DIR__ . '/zip_stream_fclose.zip', ZipArchive::CREATE);
$zip->addFromString('a.txt', 'hello');
$zip->close();

$handle = fopen('zip://' . __DIR__ . '/zip_stream_fclose.zip#a.txt', 'r');
var_dump(stream_get_contents($handle), fclose($handle));

$zip->open(__DIR__ . '/zip_stream_fclose.zip');
$handle = $zip->getStream('a.txt');
var_dump(stream_get_contents($handle), fclose($handle));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/zip_stream_fclose.zip');
?>
--EXPECT--
string(5) "hello"
bool(true)
string(5) "hello"
bool(true)
