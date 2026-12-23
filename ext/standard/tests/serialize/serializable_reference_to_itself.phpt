--TEST--
Serializable::serialize() takes a reference to the property that holds the object
--INI--
error_reporting=8191
--FILE--
<?php
class Node { public $child; }
class Item implements Serializable
{
    public function __construct(private Node $node) {}
    public function serialize() { $slot = &$this->node->child; return 'x'; }
    public function unserialize($data) {}
}
$node = new Node();
$node->child = new Item($node);
echo serialize($node), "\n";
?>
--EXPECT--
O:4:"Node":1:{s:5:"child";C:4:"Item":1:{x}}
