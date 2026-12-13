--TEST--
curl_copy_handle(): freeing a copy releases the streams of its CURLFile objects
--EXTENSIONS--
curl
--FILE--
<?php

$template = curl_init();
curl_setopt($template, CURLOPT_POSTFIELDS, ['file' => new CURLFile(__FILE__)]);
$streams = count(get_resources('stream'));

for ($i = 0; $i < 10; $i++) {
    $copy = curl_copy_handle($template);
    $clone = clone $template;
}
unset($copy, $clone);
var_dump(count(get_resources('stream')) <= $streams);

$copy = curl_copy_handle($template);
curl_setopt($template, CURLOPT_POSTFIELDS, ['file' => new CURLFile(__FILE__)]);
unset($template);
curl_setopt($copy, CURLOPT_POSTFIELDS, ['file' => new CURLFile(__FILE__)]);
unset($copy);
echo "done\n";

?>
--EXPECT--
bool(true)
done
