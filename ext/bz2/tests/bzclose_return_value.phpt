--TEST--
bzclose(), fclose() and file_put_contents() on bz2 streams report success
--EXTENSIONS--
bz2
--FILE--
<?php
$file = __DIR__ . '/bzclose_return_value.bz2';

$bz = bzopen($file, 'w');
bzwrite($bz, 'hello');
var_dump(bzclose($bz));

$bz = bzopen($file, 'r');
var_dump(bzread($bz));
var_dump(bzclose($bz));

var_dump(file_put_contents("compress.bzip2://$file", 'hello'));
$fp = fopen("compress.bzip2://$file", 'r');
var_dump(fclose($fp));
var_dump(file_get_contents("compress.bzip2://$file"));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/bzclose_return_value.bz2');
?>
--EXPECT--
bool(true)
string(5) "hello"
bool(true)
int(5)
bool(true)
string(5) "hello"
