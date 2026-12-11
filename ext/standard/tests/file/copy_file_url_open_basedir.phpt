--TEST--
copy(): file:// source inside open_basedir
--FILE--
<?php
$dir = __DIR__ . '/copy_file_url_open_basedir';
mkdir($dir);
file_put_contents("$dir/a.txt", 'A');
ini_set('open_basedir', $dir);

var_dump(copy("file://$dir/a.txt", "$dir/x.txt"));
var_dump(file_get_contents("$dir/x.txt"));
var_dump(copy("$dir/a.txt", "$dir/y.txt"));
var_dump(file_get_contents("$dir/y.txt"));
var_dump(copy('file:///etc/passwd', "$dir/z.txt"));
var_dump(file_exists("$dir/z.txt"));
?>
--CLEAN--
<?php
$dir = __DIR__ . '/copy_file_url_open_basedir';
foreach (['a.txt', 'x.txt', 'y.txt', 'z.txt'] as $file) {
    @unlink("$dir/$file");
}
rmdir($dir);
?>
--EXPECTF--
bool(true)
string(1) "A"
bool(true)
string(1) "A"

Warning: copy(): open_basedir restriction in effect. File(/etc/passwd) is not within the allowed path(s): (%s) in %s on line %d
bool(false)
bool(false)
