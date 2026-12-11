--TEST--
bzwrite(), bzread(): transfers larger than INT_MAX bytes keep the buffer offset
--EXTENSIONS--
bz2
--SKIPIF--
<?php
if (PHP_INT_SIZE != 8) die('skip 64-bit only');
if (getenv('SKIP_SLOW_TESTS')) die('skip slow test');
if (!getenv('RUN_RESOURCE_HEAVY_TESTS')) die('skip resource heavy test');
?>
--INI--
memory_limit=-1
--FILE--
<?php
$file = __DIR__ . '/bz2_large_transfer.bz2';
$size = 2147483647 + 10;
$data = str_repeat('A', $size);
for ($i = 1; $i <= 10; $i++) {
    $data[$size - $i] = 'B';
}

$bz = bzopen($file, 'w');
var_dump(bzwrite($bz, $data));
bzclose($bz);

$bz = bzopen($file, 'r');
stream_set_read_buffer($bz, 0);
$read = bzread($bz, $size);
var_dump(strlen($read), substr($read, -12));
bzclose($bz);
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/bz2_large_transfer.bz2');
?>
--EXPECT--
int(2147483657)
int(2147483657)
string(12) "AABBBBBBBBBB"
