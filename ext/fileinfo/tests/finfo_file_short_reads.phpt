--TEST--
The type does not depend on the size of the chunks returned by a stream
--EXTENSIONS--
fileinfo
--FILE--
<?php
$file = __DIR__ . '/finfo_file_short_reads.json';
file_put_contents($file, json_encode(array_fill(0, 1000, ['name' => 'product', 'price' => 12])));
var_dump(mime_content_type($file));
var_dump(mime_content_type("php://filter/read=string.rot13|string.rot13/resource=$file"));
?>
--CLEAN--
<?php
unlink(__DIR__ . '/finfo_file_short_reads.json');
?>
--EXPECT--
string(16) "application/json"
string(16) "application/json"
