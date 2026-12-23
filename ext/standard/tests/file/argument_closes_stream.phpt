--TEST--
Converting an argument closes the stream
--FILE--
<?php
class Text
{
    public function __construct(private $handle) {}
    public function __toString(): string
    {
        fclose($this->handle);
        return 'text';
    }
}
$functions = [
    fn ($handle, $text) => fwrite($handle, $text),
    fn ($handle, $text) => fprintf($handle, $text),
    fn ($handle, $text) => vfprintf($handle, $text, []),
    fn ($handle, $text) => fputcsv($handle, ['a'], escape: '', eol: $text),
    fn ($handle, $text) => stream_get_line($handle, 10, $text),
];
foreach ($functions as $function) {
    $handle = fopen('php://memory', 'w+');
    try {
        $function($handle, new Text($handle));
    } catch (TypeError $error) {
        echo $error->getMessage(), "\n";
    }
}
?>
--EXPECT--
fwrite(): supplied resource is not a valid stream resource
fprintf(): supplied resource is not a valid stream resource
vfprintf(): supplied resource is not a valid stream resource
fputcsv(): supplied resource is not a valid stream resource
stream_get_line(): supplied resource is not a valid stream resource
