--TEST--
FILTER_VALIDATE_EMAIL does not depend on the current locale
--EXTENSIONS--
filter
--SKIPIF--
<?php
if (!setlocale(LC_ALL, 'tr_TR.UTF-8')) die('skip tr_TR.UTF-8 locale not available');
?>
--FILE--
<?php
setlocale(LC_ALL, 'tr_TR.UTF-8');
var_dump(filter_var('INFO@EXAMPLE-I.com', FILTER_VALIDATE_EMAIL));
?>
--EXPECT--
string(18) "INFO@EXAMPLE-I.com"
