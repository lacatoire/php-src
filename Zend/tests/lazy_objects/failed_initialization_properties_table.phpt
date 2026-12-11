--TEST--
Lazy ghost: a failed initialization during a properties fetch does not leave an empty table
--FILE--
<?php
class P {
    public int $x;
}

$reflector = new ReflectionClass(P::class);
$make = function (int $value) use ($reflector) {
    $calls = 0;
    return $reflector->newLazyGhost(function (P $object) use ($value, &$calls) {
        if ($calls++ === 0) {
            throw new Exception('transient');
        }
        $object->x = $value;
    });
};

$a = $make(1);
$b = $make(2);
foreach ([$a, $b] as $object) {
    try {
        json_encode($object);
    } catch (Exception $e) {
    }
    $reflector->initializeLazyObject($object);
}
var_dump($a->x, $b->x, $a == $b);
echo json_encode($a), "\n", serialize($a), "\n";
?>
--EXPECT--
int(1)
int(2)
bool(false)
{"x":1}
O:1:"P":1:{s:1:"x";i:1;}
