--TEST--
Intercepted file functions find the files of a mounted directory
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
mkdir(__DIR__ . '/intercept_mounted_directory');
foreach (['a', 'b', 'c'] as $name) {
    file_put_contents(__DIR__ . '/intercept_mounted_directory/' . $name, $name);
}
$phar = new Phar(__DIR__ . '/intercept_mounted_directory.phar');
$phar['main.php'] = '<?php
Phar::interceptFileFuncs();
Phar::mount("ext", $directory);
var_dump(file_exists("ext/a"), is_file("ext/b"), file_get_contents("ext/c"), file_exists("ext/d"));';
$directory = __DIR__ . '/intercept_mounted_directory';
include 'phar://' . __DIR__ . '/intercept_mounted_directory.phar/main.php';
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/intercept_mounted_directory.phar');
@unlink(__DIR__ . '/intercept_mounted_directory/a');
@unlink(__DIR__ . '/intercept_mounted_directory/b');
@unlink(__DIR__ . '/intercept_mounted_directory/c');
@rmdir(__DIR__ . '/intercept_mounted_directory/');
?>
--EXPECT--
bool(true)
bool(true)
string(1) "c"
bool(false)
