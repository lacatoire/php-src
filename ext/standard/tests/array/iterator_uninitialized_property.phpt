--TEST--
Iterator functions whose result is not used on an object with an uninitialized property
--FILE--
<?php
class Row
{
    public int $first;
    public int $a = 1;
    public int $b;
    public int $c = 3;
}
$row = new Row();
$turns = 0;
for (@end($row); @key($row) !== null && $turns < 6; @prev($row)) {
    echo @key($row), ' ';
    $turns++;
}
echo "\n";
@reset($row);
@next($row);
echo @key($row), "\n";
?>
--EXPECT--
c a 
c
