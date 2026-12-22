--TEST--
DateInterval property write when the error handler releases the object
--FILE--
<?php
class Holder {
    public ?DateInterval $interval;
    public array $others = [];
}

$holder = new Holder();
set_error_handler(function (int $level, string $message) use ($holder) {
    echo $message, "\n";
    $holder->interval = null;
    $holder->others = [new DateInterval('PT7S'), new DateInterval('PT7S')];
    return true;
});
foreach (['s', 'f'] as $property) {
    $holder->interval = new DateInterval('PT5S');
    $holder->interval->$property = new stdClass();
    foreach ($holder->others as $other) {
        echo $other->s, ' ', $other->f, "\n";
    }
}
?>
--EXPECT--
Object of class stdClass could not be converted to int
7 0
7 0
Object of class stdClass could not be converted to float
7 0
7 0
