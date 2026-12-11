--TEST--
curl_multi_close() and curl_multi_exec(): an error handler for a closed stream can close the multi handle
--EXTENSIONS--
curl
--FILE--
<?php
foreach (['curl_multi_close', 'curl_multi_exec'] as $function) {
    $mh = curl_multi_init();
    $a = curl_init('http://127.0.0.1:1/');
    $stream = fopen('php://memory', 'w+');
    curl_setopt($a, CURLOPT_STDERR, $stream);
    curl_multi_add_handle($mh, $a);
    curl_multi_add_handle($mh, curl_init('http://127.0.0.1:1/'));
    fclose($stream);

    set_error_handler(function ($errno, $message) use ($mh) {
        echo $message, "\n";
        curl_multi_close($mh);
        return true;
    });
    if ($function === 'curl_multi_exec') {
        curl_multi_exec($mh, $running);
    } else {
        curl_multi_close($mh);
    }
    restore_error_handler();
}
echo "done\n";
?>
--EXPECTF--
curl_multi_close(): CURLOPT_STDERR resource has gone away, resetting to stderr

Warning: curl_multi_close(): CURLOPT_STDERR resource has gone away, resetting to stderr in %s on line %d
curl_multi_exec(): CURLOPT_STDERR resource has gone away, resetting to stderr

Warning: curl_multi_close(): CURLOPT_STDERR resource has gone away, resetting to stderr in %s on line %d
done
