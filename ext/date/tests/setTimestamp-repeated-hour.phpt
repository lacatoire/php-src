--TEST--
DateTime::setTimestamp() in a repeated hour without a DST change
--FILE--
<?php
$zone = new DateTimeZone('America/Ciudad_Juarez');
foreach ([new DateTime('@0'), new DateTimeImmutable('@0')] as $date) {
    $date = $date->setTimezone($zone)->setTimestamp(1669788000);
    echo $date->getTimestamp(), ' ', $date->format('c'), "\n";
}
?>
--EXPECT--
1669788000 2022-11-29T23:00:00-07:00
1669788000 2022-11-29T23:00:00-07:00
