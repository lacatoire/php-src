--TEST--
finfo with a relative directory in the MAGIC variable
--EXTENSIONS--
fileinfo
--FILE--
<?php
$directory = __DIR__ . '/finfo_relative_magic_directory';
mkdir("$directory/app", recursive: true);
mkdir("$directory/rules");
file_put_contents("$directory/rules/rule", "0\tstring\tZQX\tCUSTOM match\n");
chdir("$directory/app");
putenv('MAGIC=../rules');
echo @(new finfo())->buffer('ZQXdata'), "\n";
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/finfo_relative_magic_directory/rules/rule');
@rmdir(__DIR__ . '/finfo_relative_magic_directory/rules');
@rmdir(__DIR__ . '/finfo_relative_magic_directory/app');
@rmdir(__DIR__ . '/finfo_relative_magic_directory');
?>
--EXPECT--
CUSTOM match
