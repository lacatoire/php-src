--TEST--
curl_setopt(): a rejected inaccessible callable is not kept by the handle
--EXTENSIONS--
curl
--FILE--
<?php

class K {
    private function p() {
        echo "private method called\n";
        return 0;
    }
}

$ch = curl_init('file://' . __FILE__);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_NOPROGRESS, false);
curl_setopt($ch, CURLOPT_XFERINFOFUNCTION, fn() => 0);
try {
    curl_setopt($ch, CURLOPT_XFERINFOFUNCTION, [new K, 'p']);
} catch (Throwable $e) {
    echo $e::class, ': ', $e->getMessage(), "\n";
}
var_dump(curl_exec($ch) !== false);

$mh = curl_multi_init();
try {
    curl_multi_setopt($mh, CURLMOPT_PUSHFUNCTION, [new K, 'p']);
} catch (Throwable $e) {
    echo $e::class, ': ', $e->getMessage(), "\n";
}
unset($ch, $mh);
echo "done\n";

?>
--EXPECT--
TypeError: curl_setopt(): Argument #3 ($value) must be a valid callback for option CURLOPT_XFERINFOFUNCTION, cannot access private method K::p()
bool(true)
TypeError: curl_multi_setopt(): Argument #3 ($value) must be a valid callback for option CURLMOPT_PUSHFUNCTION, cannot access private method K::p()
done
