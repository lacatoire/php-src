--TEST--
class_uses(): returns the declared trait name, not the name written in the use statement
--FILE--
<?php
trait NewName {}
class_alias(NewName::class, 'OldName');
class A { use OldName; }
class B { use newname; }
class C { use NewName; use newname; use OldName; }

var_export([class_uses('A'), class_uses('B'), class_uses('C')]);
echo "\n";
?>
--EXPECT--
array (
  0 => 
  array (
    'NewName' => 'NewName',
  ),
  1 => 
  array (
    'NewName' => 'NewName',
  ),
  2 => 
  array (
    'NewName' => 'NewName',
  ),
)
