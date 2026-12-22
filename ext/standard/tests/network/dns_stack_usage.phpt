--TEST--
DNS functions do not overflow the stack next to the limit
--SKIPIF--
<?php
if (!function_exists('dns_get_record')) die('skip DNS functions not available');
if (ini_get('zend.max_allowed_stack_size') === false) die('skip no stack limit support');
?>
--FILE--
<?php
function resolve() {
    global $function;
    match ($function) {
        'checkdnsrr' => checkdnsrr('a..b'),
        'dns_get_mx' => dns_get_mx('a..b', $hosts),
        'dns_get_record' => @dns_get_record('a..b', DNS_A),
    };
    array_map('resolve', [1]);
}
foreach (['checkdnsrr', 'dns_get_mx', 'dns_get_record'] as $function) {
    try {
        resolve();
    } catch (Error $e) {
        echo strtok($e->getMessage(), ' '), "\n";
    }
}
?>
--EXPECT--
Maximum
Maximum
Maximum
