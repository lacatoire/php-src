--TEST--
Backtrace in a file included by spl_autoload() during a frameless call
--FILE--
<?php
file_put_contents(__DIR__ . '/autoloadbacktracegadget.php', '<?php
$name = "default-" . PHP_OS;
debug_print_backtrace();
class AutoloadBacktraceGadget {}
');
set_include_path(__DIR__);
spl_autoload_register();
function probe($name) {
    return class_exists($name);
}
var_dump(probe('\\AutoloadBacktrace' . strrev('tegdaG')));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/autoloadbacktracegadget.php');
?>
--EXPECTF--
#0 [internal function]: spl_autoload('AutoloadBacktra...')
#1 %s(%d): class_exists('default-%s')
#2 %s(%d): probe('default-%s')
bool(true)
