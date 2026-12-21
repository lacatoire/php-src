--TEST--
The "Z" time zone designator
--FILE--
<?php
foreach (['2026-11-24T12:34:56Z', '2026-11-24T12:34:56 z'] as $text) {
    $date = new DateTime($text);
    echo $date->getTimestamp(), ' ', $date->getTimezone()->getName(), ' ', $date->format('T P'), "\n";
}
?>
--EXPECT--
1795523696 Z Z +00:00
1795523696 Z Z +00:00
