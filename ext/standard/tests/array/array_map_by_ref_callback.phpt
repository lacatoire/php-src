--TEST--
array_map(): references returned by the callback are not kept in the result
--FILE--
<?php
class Config
{
    private array $values = ['host' => 'localhost', 'port' => '5432'];
    public function &get(string $name) { return $this->values[$name]; }
    public function dump(): string { return json_encode($this->values); }
}

$config = new Config();
$result = array_map([$config, 'get'], ['host', 'port']);
$result[0] = 'changed';
echo $config->dump(), "\n";

$config = new Config();
$result = array_map(function &($a, $b) use ($config) { return $config->get($a); }, ['host'], [1]);
$result[0] = 'changed';
echo $config->dump(), "\n";

function &last(int $value) { static $slot; $slot = $value; return $slot; }
echo json_encode(array_map('last', [1, 2, 3])), "\n";
echo json_encode(array_map('last', ['a' => 1, 'b' => 2])), "\n";
echo json_encode(array_map('last', [1, 2], [3, 4])), "\n";
?>
--EXPECT--
{"host":"localhost","port":"5432"}
{"host":"localhost","port":"5432"}
[1,2,3]
{"a":1,"b":2}
[1,2]
