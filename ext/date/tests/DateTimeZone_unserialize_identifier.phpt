--TEST--
DateTimeZone keeps an identifier that is also an abbreviation when it is unserialized
--FILE--
<?php
$summer = new DateTime('2024-07-15 12:00 UTC');
foreach (['CET', 'EET', 'MET', 'WET', 'Europe/Paris'] as $name) {
    date_default_timezone_set($name);
    $zone = (new DateTime('2024-07-15 12:00'))->getTimezone();
    $state = $zone->__serialize();
    $copy = unserialize(serialize($zone));
    echo $name, ' ', $state['timezone_type'], ' ', $zone->getOffset($summer), ' ', $copy->getOffset($summer), ' ',
        DateTimeZone::__set_state($state)->getOffset($summer), "\n";
}

echo "Not an identifier:\n";
foreach (['EDT', '+02:00', "CET\0"] as $name) {
    try {
        var_dump(DateTimeZone::__set_state(['timezone_type' => 3, 'timezone' => $name])->getName());
    } catch (Throwable $e) {
        echo $e::class, ': ', $e->getMessage(), "\n";
    }
}
?>
--EXPECT--
CET 3 7200 7200 7200
EET 3 10800 10800 10800
MET 3 7200 7200 7200
WET 3 3600 3600 3600
Europe/Paris 3 7200 7200 7200
Not an identifier:
string(3) "EDT"
string(6) "+02:00"
Error: Invalid serialization data for DateTimeZone object
