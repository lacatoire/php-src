--TEST--
Options set after a closed CURLOPT_FILE or CURLOPT_WRITEHEADER stream are kept
--EXTENSIONS--
curl
--FILE--
<?php
$path = __DIR__ . '/curl_setopt_after_closed_file_stream.txt';
file_put_contents($path, 'hello-body');

function newHandle(string $path) {
    $ch = curl_init('file://' . $path);
    curl_setopt($ch, CURLOPT_PROTOCOLS, CURLPROTO_FILE);
    return $ch;
}

$ch = newHandle($path);
$file = fopen('php://temp', 'w+');
curl_setopt($ch, CURLOPT_FILE, $file);
curl_exec($ch);
fclose($file);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
var_dump(curl_exec($ch));
var_dump(curl_exec($ch));

$ch = newHandle($path);
$file = fopen('php://temp', 'w+');
curl_setopt($ch, CURLOPT_FILE, $file);
curl_exec($ch);
fclose($file);
curl_setopt($ch, CURLOPT_WRITEFUNCTION, function ($ch, $data) {
    echo "write: $data\n";
    return strlen($data);
});
var_dump(curl_exec($ch));
var_dump(curl_exec($ch));

$ch = newHandle($path);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$headers = fopen('php://temp', 'w+');
curl_setopt($ch, CURLOPT_WRITEHEADER, $headers);
curl_exec($ch);
fclose($headers);
$count = 0;
curl_setopt($ch, CURLOPT_HEADERFUNCTION, function ($ch, $header) use (&$count) {
    $count++;
    return strlen($header);
});
curl_exec($ch);
curl_exec($ch);
var_dump($count > 0);
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/curl_setopt_after_closed_file_stream.txt');
?>
--EXPECTF--
Warning: curl_exec(): CURLOPT_FILE resource has gone away, resetting to default in %s on line %d
string(10) "hello-body"
string(10) "hello-body"

Warning: curl_exec(): CURLOPT_FILE resource has gone away, resetting to default in %s on line %d
write: hello-body
bool(true)
write: hello-body
bool(true)

Warning: curl_exec(): CURLOPT_WRITEHEADER resource has gone away, resetting to default in %s on line %d
bool(true)
