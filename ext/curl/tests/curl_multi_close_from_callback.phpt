--TEST--
curl_multi_close() throws when called from a callback of a running transfer
--EXTENSIONS--
curl
--FILE--
<?php
$file = __DIR__ . '/curl_multi_close_from_callback.txt';
file_put_contents($file, str_repeat('a', 100000));

$mh = curl_multi_init();
$ch = curl_init('file://' . $file);
curl_setopt($ch, CURLOPT_WRITEFUNCTION, function ($ch, $data) use ($mh) {
    static $calls = 0;
    if ($calls++ === 0) {
        try {
            curl_multi_close($mh);
        } catch (Error $e) {
            echo $e->getMessage(), "\n";
        }
    }
    return strlen($data);
});
curl_multi_add_handle($mh, $ch);
unset($ch);
do {
    curl_multi_exec($mh, $running);
} while ($running);
echo "done\n";
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/curl_multi_close_from_callback.txt');
?>
--EXPECT--
curl_multi_close(): Attempt to close cURL multi handle from a callback
done
