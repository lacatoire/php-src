--TEST--
checkdnsrr() does not count the CNAME of an alias as a record of another type
--SKIPIF--
<?php
if (getenv('SKIP_ONLINE_TESTS')) die('skip online test');
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
if (!checkdnsrr('www.wikipedia.org', 'CNAME')) die('skip www.wikipedia.org is not a CNAME here');
?>
--FILE--
<?php
var_dump(checkdnsrr('www.wikipedia.org', 'CNAME'));
var_dump(checkdnsrr('www.wikipedia.org', 'MX'));
var_dump(getmxrr('www.wikipedia.org', $hosts));
?>
--EXPECT--
bool(true)
bool(false)
bool(false)
