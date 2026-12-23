--TEST--
The stat cache is cleared after an operation of a user wrapper
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip chown() and chgrp() are not supported on Windows');
?>
--FILE--
<?php
class Memory
{
    public static $stat = false;
    public $context;
    public function url_stat($path, $flags) { return self::$stat; }
    public function unlink($path) { self::$stat = false; return true; }
    public function rename($from, $to) { self::$stat = false; return true; }
    public function rmdir($path, $options) { self::$stat = false; return true; }
    public function stream_metadata($path, $option, $value) { self::$stat['size'] = 2; return true; }
}
stream_wrapper_register('memory', 'Memory');
$operations = [
    'unlink' => fn () => unlink('memory://a'),
    'rename' => fn () => rename('memory://a', 'memory://b'),
    'rmdir' => fn () => rmdir('memory://a'),
    'chmod' => fn () => chmod('memory://a', 0600),
    'chown' => fn () => chown('memory://a', 0),
    'chgrp' => fn () => chgrp('memory://a', 0),
    'touch' => fn () => touch('memory://a'),
];
foreach ($operations as $name => $operation) {
    Memory::$stat = ['mode' => 0100644, 'size' => 1];
    clearstatcache();
    $before = filesize('memory://a');
    $operation();
    echo $name, ': ', json_encode([$before, file_exists('memory://a') ? filesize('memory://a') : false]), "\n";
}
?>
--EXPECT--
unlink: [1,false]
rename: [1,false]
rmdir: [1,false]
chmod: [1,2]
chown: [1,2]
chgrp: [1,2]
touch: [1,2]
