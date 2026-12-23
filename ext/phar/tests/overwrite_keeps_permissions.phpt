--TEST--
Overwriting an entry keeps its permissions
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
$phar = new Phar(__DIR__ . '/overwrite_keeps_permissions.phar');
$phar['secret.txt'] = 'old';
$phar['secret.txt']->chmod(0600);
file_put_contents('phar://' . __DIR__ . '/overwrite_keeps_permissions.phar/secret.txt', 'new');
printf("%o\n", $phar['secret.txt']->getPerms());
$phar['secret.txt'] = 'newer';
printf("%o\n", $phar['secret.txt']->getPerms());
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/overwrite_keeps_permissions.phar');
?>
--EXPECT--
100600
100600
