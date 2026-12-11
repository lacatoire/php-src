--TEST--
Autoloading does not return a class that another fiber is still linking
--FILE--
<?php
spl_autoload_register(function ($class) {
    if ($class === 'P') {
        Fiber::suspend();
        eval('class P {}');
        return;
    }
    if (Fiber::getCurrent() && !isset($GLOBALS['seen'])) {
        $GLOBALS['seen'] = true;
        Fiber::suspend();
    }
    require_once __DIR__ . '/autoload_unlinked_class_fibers.inc';
});

$first = new Fiber(function () {
    var_dump(class_parents('A'));
});
$first->start();
$second = new Fiber(function () {
    require_once __DIR__ . '/autoload_unlinked_class_fibers.inc';
});
$second->start();
$first->resume();
?>
--EXPECTF--
Warning: class_parents(): Class A does not exist and could not be loaded in %s on line %d
bool(false)
