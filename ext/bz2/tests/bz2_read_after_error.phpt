--TEST--
bzread(): reading again after a decompression error does not crash
--EXTENSIONS--
bz2
--FILE--
<?php
mt_srand(7);
$raw = '';
for ($k = 0; $k < 5000; $k++) {
    $raw .= pack('N', mt_rand());
}
$data = bzcompress($raw, 1);
for ($k = mt_rand(1, 3); $k--;) {
    $pos = mt_rand(4, mt_rand(0, 1) ? 60 : 400);
    $bit = mt_rand(0, 7);
    $data[$pos] = chr(ord($data[$pos]) ^ (1 << $bit));
}
$file = __DIR__ . '/bz2_read_after_error.bz2';
file_put_contents($file, $data);

$bz = bzopen($file, 'r');
var_dump(bzread($bz, 10));
var_dump(bzread($bz, 1 << 20));
var_dump(bzerrno($bz));
var_dump(bzread($bz, 1 << 20));
var_dump(bzread($bz, 1 << 20));
bzclose($bz);
echo "Done\n";
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/bz2_read_after_error.bz2');
?>
--EXPECT--
bool(false)
bool(false)
int(-4)
bool(false)
bool(false)
Done
