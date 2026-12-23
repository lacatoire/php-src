--TEST--
Converting a value closes the stream
--FILE--
<?php
class Text
{
    public function __construct(private $handle) {}
    public function __toString(): string
    {
        var_dump(@fclose($this->handle));
        return 'text';
    }
}
$handle = fopen('php://memory', 'w+');
$text = new Text($handle);
fprintf($handle, "[%s]\n", $text);
vfprintf($handle, "[%s]\n", [$text]);
fputcsv($handle, ['a', $text], escape: '');
rewind($handle);
echo stream_get_contents($handle);
var_dump(fclose($handle));
?>
--EXPECT--
bool(false)
bool(false)
bool(false)
[text]
[text]
a,text
bool(true)
