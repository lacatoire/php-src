--TEST--
error_log() with the name of an anonymous class
--FILE--
<?php
$file = __DIR__ . '/error_log_anonymous_class.log';
ini_set('error_log', $file);
$user = new class {
    public function __construct(public readonly int $id = 1) {}
};
try {
    $user->id = 2;
} catch (Error $error) {
    error_log($error);
}
echo file_get_contents($file);
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/error_log_anonymous_class.log');
?>
--EXPECTF--
[%s] Error: Cannot modify readonly property class@anonymous%s::$id in %s:%d
Stack trace:
#0 {main}
