--TEST--
createFromFormat() reports the position of U errors
--FILE--
<?php
date_default_timezone_set('UTC');
DateTime::createFromFormat('!d/m/Y U', '01/02/2024 x');
var_export(DateTime::getLastErrors()['errors']);
?>
--EXPECT--
array (
  11 => 'Found unexpected data',
)