--TEST--
EnchantDictionary: the garbage collector sees the broker
--EXTENSIONS--
enchant
--FILE--
<?php
$pwl = __DIR__ . '/dict_broker_cycle.pwl';
touch($pwl);

$cache = new WeakMap();
for ($i = 0; $i < 5; $i++) {
    $broker = enchant_broker_init();
    $cache[$broker] = enchant_broker_request_pwl_dict($broker, $pwl);
    unset($broker);
}
gc_collect_cycles();
var_dump(count($cache));

// The dictionary no longer holds the broker once it has been freed
$broker = enchant_broker_init();
$dictionary = enchant_broker_request_pwl_dict($broker, $pwl);
@enchant_broker_free_dict($dictionary);
$cycle = new stdClass();
$cycle->self = $cycle;
$cycle->dictionary = $dictionary;
unset($broker, $dictionary, $cycle);
var_dump(gc_collect_cycles() > 0);
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/dict_broker_cycle.pwl');
?>
--EXPECT--
int(0)
bool(true)
