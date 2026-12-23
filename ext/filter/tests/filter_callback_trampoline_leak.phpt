--TEST--
FILTER_CALLBACK does not leak when the callback goes through __call()
--EXTENSIONS--
filter
--FILE--
<?php
class Cleaner
{
    public function __call($name, $arguments)
    {
        return $name . ':' . trim($arguments[0]);
    }

    public static function __callStatic($name, $arguments)
    {
        return $name . '::' . trim($arguments[0]);
    }
}

$start = memory_get_usage();
for ($i = 0; $i < 100; $i++) {
    $method = filter_var(' x ', FILTER_CALLBACK, ['options' => [new Cleaner(), 'clean']]);
    $static = filter_var(' x ', FILTER_CALLBACK, ['options' => 'Cleaner::clean']);
}
var_dump($method, $static, memory_get_usage() - $start < 5000);
?>
--EXPECT--
string(7) "clean:x"
string(8) "clean::x"
bool(true)
