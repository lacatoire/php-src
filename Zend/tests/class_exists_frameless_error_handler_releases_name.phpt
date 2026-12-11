--TEST--
class_exists() frameless: an error handler releasing the name while $autoload is parsed
--FILE--
<?php
class BBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBBB {}

set_error_handler(function () {
    global $name;
    $name = null;
    $GLOBALS['k'] = str_repeat('B', 40);
    return true;
});

function check() {
    global $name;
    $name = str_repeat('A', 40);
    var_dump(class_exists($name, null));
}
check();
?>
--EXPECT--
bool(false)
