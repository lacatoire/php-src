--TEST--
class_alias(): the redeclaration warning describes the class holding the name
--FILE--
<?php

interface Source {}

class Holder {}
interface IHolder {}

class_alias('Source', 'Holder');
class_alias('Holder', 'IHolder');
class_alias('Holder', 'stdClass');

?>
--EXPECTF--
Warning: Cannot redeclare class Holder (previously declared in %s:%d) in %s on line %d

Warning: Cannot redeclare interface IHolder (previously declared in %s:%d) in %s on line %d

Warning: Cannot redeclare class stdClass in %s on line %d
