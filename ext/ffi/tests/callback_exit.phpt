--TEST--
FFI: exit() in a callback
--EXTENSIONS--
ffi
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
?>
--INI--
ffi.enable=1
--FILE--
<?php
register_shutdown_function(function () {
    echo "shutdown\n";
});

$ffi = FFI::cdef('
    typedef int (*comparator)(const void *, const void *);
    void qsort(void *, size_t, size_t, comparator);
');
$numbers = $ffi->new('int[3]');
$ffi->qsort($numbers, 3, 4, function ($a, $b) {
    exit("exit\n");
});
echo "not reached\n";
?>
--EXPECT--
exit
shutdown
