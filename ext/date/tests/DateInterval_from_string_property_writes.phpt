--TEST--
DateInterval created from a string keeps property writes when exported
--FILE--
<?php
$date = new DateTimeImmutable('2024-01-10');

function show(DateTimeImmutable $date, DateInterval $interval): void {
    $copies = [
        $interval,
        clone $interval,
        unserialize(serialize($interval)),
        unserialize(serialize(unserialize(serialize($interval)))),
        eval('return ' . var_export($interval, true) . ';'),
    ];
    foreach ($copies as $copy) {
        echo $date->add($copy)->format('Y-m-d H:i:s.u'), "\n";
    }
}

$interval = DateInterval::createFromDateString('1 day');
$interval->invert = 1;
show($date, $interval);

$interval = DateInterval::createFromDateString('next weekday');
$interval->h = 5;
$interval->f = 0.5;
show($date, $interval);

echo serialize(DateInterval::createFromDateString('1 day')), "\n";
echo serialize($interval), "\n";
?>
--EXPECT--
2024-01-09 00:00:00.000000
2024-01-09 00:00:00.000000
2024-01-09 00:00:00.000000
2024-01-09 00:00:00.000000
2024-01-09 00:00:00.000000
2024-01-11 05:00:00.500000
2024-01-11 05:00:00.500000
2024-01-11 05:00:00.500000
2024-01-11 05:00:00.500000
2024-01-11 05:00:00.500000
O:12:"DateInterval":2:{s:11:"from_string";b:1;s:11:"date_string";s:5:"1 day";}
O:12:"DateInterval":11:{s:11:"from_string";b:1;s:11:"date_string";s:12:"next weekday";s:1:"y";i:0;s:1:"m";i:0;s:1:"d";i:0;s:1:"h";i:5;s:1:"i";i:0;s:1:"s";i:0;s:1:"f";d:0.5;s:6:"invert";i:0;s:4:"days";b:0;}
