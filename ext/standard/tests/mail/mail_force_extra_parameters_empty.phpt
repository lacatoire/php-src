--TEST--
An empty mail.force_extra_parameters replaces the parameters of the script
--INI--
sendmail_path="printf 'arguments: [%s]\n'"
mail.force_extra_parameters=
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip sendmail_path is not used on Windows');
?>
--FILE--
<?php
var_dump(mail('a@example.com', 'subject', 'message', '', '-fscript@example.com'));
?>
--EXPECT--
arguments: []
bool(true)
