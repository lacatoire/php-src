--TEST--
The time of the root and of the directories of an archive
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
foreach (['phar' => 'Phar', 'tar' => 'PharData', 'zip' => 'PharData'] as $ext => $class) {
    $archive = new $class(__DIR__ . '/directory_time.' . $ext);
    $archive['dir/file.txt'] = 'x';
    $copy = __DIR__ . '/directory_time-copy.' . $ext;
    copy(__DIR__ . '/directory_time.' . $ext, $copy);
    $time = filemtime("phar://$copy/dir/file.txt");
    var_dump(filemtime("phar://$copy/dir") === $time);
    var_dump(filemtime("phar://$copy/") === $time);
}
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/directory_time.phar');
@unlink(__DIR__ . '/directory_time-copy.phar');
@unlink(__DIR__ . '/directory_time.zip');
@unlink(__DIR__ . '/directory_time-copy.zip');
@unlink(__DIR__ . '/directory_time.tar');
@unlink(__DIR__ . '/directory_time-copy.tar');
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
