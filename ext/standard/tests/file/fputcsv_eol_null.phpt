--TEST--
The $eol parameter of fputcsv() is nullable
--FILE--
<?php
declare(strict_types=1);
echo (new ReflectionFunction('fputcsv'))->getParameters()[5], "\n";
$stream = fopen('php://memory', 'w+');
var_dump(fputcsv($stream, ['a', 'b'], ',', '"', '', null));
rewind($stream);
var_dump(stream_get_contents($stream));
?>
--EXPECT--
Parameter #5 [ <optional> ?string $eol = "\n" ]
int(4)
string(4) "a,b
"
