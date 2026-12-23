--TEST--
An entry that cannot be compressed after others
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--SKIPIF--
<?php
if (extension_loaded('bz2')) die('skip bz2 must not be loaded');
?>
--FILE--
<?php
$handles = [];
foreach ([Phar::GZ, Phar::GZ, Phar::BZ2] as $i => $compression) {
    $context = stream_context_create(['phar' => ['compress' => $compression]]);
    $handles[$i] = fopen('phar://' . __DIR__ . '/compress_failure.phar/' . $i, 'w', false, $context);
    fwrite($handles[$i], 'x');
}
foreach ($handles as $handle) {
    @fclose($handle);
}
echo "Done\n";
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/compress_failure.phar');
?>
--EXPECT--
Done
