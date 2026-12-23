--TEST--
Errors recorded while others are emitted
--FILE--
<?php
ob_start(function ($buffer) {
    if (!class_exists('Items', false)) {
        class Items implements Countable
        {
            public function count() { return 0; }
        }
    }
    return $buffer;
}, 1);
if (true) {
    class Collection implements Countable, IteratorAggregate
    {
        public function count() { return 0; }
        public function getIterator() { return new ArrayIterator([]); }
    }
}
echo "done\n";
?>
--EXPECTF--
%ADeprecated: Return type of Collection::count()%A
Deprecated: Return type of Collection::getIterator()%A
done
