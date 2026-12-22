--TEST--
gzcompress(), gzencode(), gzdeflate(): data that does not compress is accepted at every level
--EXTENSIONS--
zlib
--FILE--
<?php
mt_srand(1);
$data = '';
for ($i = 0; $i < 5000; $i++) {
    $data .= chr(mt_rand(0, 255));
}

for ($level = -1; $level <= 9; $level++) {
    foreach (['gzcompress' => 'gzuncompress', 'gzencode' => 'gzdecode', 'gzdeflate' => 'gzinflate'] as $encode => $decode) {
        foreach ([$data, '', 'a', str_repeat('a', 100000)] as $input) {
            if ($decode($encode($input, $level)) !== $input) {
                echo "$encode() at level $level: wrong result for ", strlen($input), " bytes\n";
            }
        }
    }
}
echo "Done\n";
?>
--EXPECT--
Done
