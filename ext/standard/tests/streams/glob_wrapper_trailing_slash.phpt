--TEST--
glob:// with a pattern that ends with a slash
--FILE--
<?php
$directory = __DIR__ . '/glob_wrapper_trailing_slash';
mkdir("$directory/one", 0777, true);
mkdir("$directory/two");
touch("$directory/file");

var_dump(scandir("glob://$directory/*/"));

$iterator = new GlobIterator("$directory/*/");
var_dump(count($iterator), iterator_count($iterator));
foreach ($iterator as $path => $file) {
    var_dump(str_replace($directory, '', $path), $file->getFilename(), $file->isDir(), $iterator->getPath() === $directory);
}
?>
--CLEAN--
<?php
$directory = __DIR__ . '/glob_wrapper_trailing_slash';
@unlink("$directory/file");
@rmdir("$directory/one");
@rmdir("$directory/two");
@rmdir($directory);
?>
--EXPECT--
array(2) {
  [0]=>
  string(3) "one"
  [1]=>
  string(3) "two"
}
int(2)
int(2)
string(4) "/one"
string(3) "one"
bool(true)
bool(true)
string(4) "/two"
string(3) "two"
bool(true)
bool(true)
