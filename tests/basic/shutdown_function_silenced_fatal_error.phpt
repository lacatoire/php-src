--TEST--
Shutdown functions get the error level back after a fatal error silenced with @
--INI--
error_reporting=E_ALL
--FILE--
<?php
register_shutdown_function(function () {
    var_dump(error_reporting() === E_ALL);
    echo $undefined;
});

function fail()
{
    eval('class A implements Countable {}');
}

@fail();
?>
--EXPECTF--
Fatal error: Class A contains 1 abstract method and must %s
%Abool(true)

Warning: Undefined variable $undefined in %s on line %d
