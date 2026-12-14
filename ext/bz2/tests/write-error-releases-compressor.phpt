--TEST--
bzclose() releases the compressor after a write error
--EXTENSIONS--
bz2
--SKIPIF--
<?php
if (!file_exists('/dev/full') || !is_readable('/proc/self/status')) die('skip requires /dev/full and /proc');
?>
--FILE--
<?php
function vsz() {
    preg_match('/VmSize:\s+(\d+)/', file_get_contents('/proc/self/status'), $m);
    return intdiv($m[1], 1024);
}

$before = vsz();
for ($i = 0; $i < 20; $i++) {
    $bz = bzopen('/dev/full', 'w');
    bzwrite($bz, 'hello');
    bzclose($bz);

    $handle = fopen('/dev/full', 'w');
    $bz = bzopen($handle, 'w');
    bzwrite($bz, 'hello');
    bzclose($bz);
}
var_dump(vsz() - $before < 50);
?>
--EXPECT--
bool(true)
