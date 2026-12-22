--TEST--
easter_date(): daylight saving time starts at midnight on Easter Sunday
--EXTENSIONS--
calendar
--ENV--
TZ=EET-2EEST,M3.5.0/0,M10.5.0/0
--INI--
date.timezone=Asia/Beirut
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
?>
--FILE--
<?php
echo date('D Y-m-d H:i T', easter_date(2024)), "\n";
?>
--EXPECT--
Sun 2024-03-31 01:00 EEST
