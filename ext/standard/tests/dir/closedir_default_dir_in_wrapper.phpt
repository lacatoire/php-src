--TEST--
closedir() without a handle from dir_closedir() of the default directory throws
--FILE--
<?php
class LazyDirWrapper {
    public $context;
    function dir_opendir($path, $options) { return true; }
    function dir_closedir() { closedir(); return true; }
}
stream_wrapper_register('lazy', LazyDirWrapper::class);
$dir = opendir('lazy://x');
try {
    closedir($dir);
} catch (TypeError $e) {
    echo $e->getMessage(), "\n";
}
echo "Done\n";
?>
--EXPECTF--
Deprecated: closedir(): Passing null is deprecated, instead the last opened directory stream should be provided in %s on line %d
No resource supplied
Done
