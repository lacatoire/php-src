--TEST--
Phar: opening a directory whose path is only the start of an entry name fails
--EXTENSIONS--
phar
--FILE--
<?php
$file = __DIR__ . '/opendir_entry_name_prefix.tar';
$phar = new PharData($file);
$phar['config.php'] = 'x';
$phar['sub/dir/file.txt'] = 'x';

foreach (['conf', 'sub/di', 'sub', 'sub/', 'sub/dir', ''] as $dir) {
    echo "$dir: ", json_encode(@scandir("phar://$file/$dir")), "\n";
}
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/opendir_entry_name_prefix.tar');
?>
--EXPECT--
conf: false
sub/di: false
sub: ["dir"]
sub/: ["dir"]
sub/dir: ["file.txt"]
: ["config.php","sub"]
