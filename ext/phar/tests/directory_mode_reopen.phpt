--TEST--
The mode of a directory is kept when the archive is reopened
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
$phar = new Phar(__DIR__ . '/directory_mode_reopen.phar');
$phar->addEmptyDir('private');
$phar['private']->chmod(0700);
copy(__DIR__ . '/directory_mode_reopen.phar', __DIR__ . '/directory_mode_reopen-copy.phar');
printf("%o\n", (new Phar(__DIR__ . '/directory_mode_reopen-copy.phar'))['private']->getPerms());
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/directory_mode_reopen.phar');
@unlink(__DIR__ . '/directory_mode_reopen-copy.phar');
?>
--EXPECT--
40700
