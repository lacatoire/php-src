--TEST--
A bare hour with a meridian can follow a month and a day
--FILE--
<?php
date_default_timezone_set('UTC');
foreach (['December 25, 10 a.m.', 'Dec 25 10am', 'December 25 7 PM'] as $string) {
    echo date_create($string)->format('m-d H:i T'), "\n";
}
?>
--EXPECT--
12-25 10:00 UTC
12-25 10:00 UTC
12-25 19:00 UTC
