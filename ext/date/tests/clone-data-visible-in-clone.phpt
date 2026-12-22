--TEST--
__clone() of date classes sees the copied data
--FILE--
<?php
class Day extends DateTimeImmutable
{
    public function __clone()
    {
        echo __CLASS__, ': ', $this->format('Y-m-d'), "\n";
    }
}

class Zone extends DateTimeZone
{
    public function __clone()
    {
        echo __CLASS__, ': ', $this->getName(), "\n";
    }
}

class Interval extends DateInterval
{
    public function __clone()
    {
        echo __CLASS__, ': ', $this->format('%d'), "\n";
    }
}

class Period extends DatePeriod
{
    public function __clone()
    {
        echo __CLASS__, ': ', $this->getStartDate()->format('Y-m-d'), "\n";
    }
}

echo (new Day('2024-01-01'))->modify('+1 day')->format('Y-m-d'), "\n";
clone new Zone('Europe/Paris');
clone new Interval('P3D');
clone new Period(new DateTime('2024-02-01'), new Interval('P1D'), 1);
?>
--EXPECT--
Day: 2024-01-01
2024-01-02
Zone: Europe/Paris
Interval: 3
Period: 2024-02-01
