--TEST--
ZipArchive::addGlob() ignores directories
--EXTENSIONS--
zip
--FILE--
<?php
$dir = __DIR__ . '/addglob_directory';
mkdir("$dir/sub", recursive: true);
touch("$dir/a.txt");
$zip = new ZipArchive();
$zip->open("$dir.zip", ZipArchive::CREATE);
var_dump(array_map(basename(...), $zip->addGlob("$dir/*")));
var_dump($zip->close());
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/addglob_directory/a.txt');
@rmdir(__DIR__ . '/addglob_directory/sub');
@rmdir(__DIR__ . '/addglob_directory');
@unlink(__DIR__ . '/addglob_directory.zip');
?>
--EXPECT--
array(1) {
  [0]=>
  string(5) "a.txt"
}
bool(true)
