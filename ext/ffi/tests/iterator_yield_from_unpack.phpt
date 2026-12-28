--TEST--
FFI: yield from and unpacking of a C array
--EXTENSIONS--
ffi
--INI--
ffi.enable=1
--FILE--
<?php
$array = FFI::cdef()->new('int[3]');
$array[0] = 10;
$array[1] = 20;
$array[2] = 30;

function gen($array)
{
    yield from $array;
}

echo json_encode(iterator_to_array(gen($array))), "\n";
echo json_encode([...$array]), "\n";
echo max(...$array), "\n";
?>
--EXPECT--
[10,20,30]
[10,20,30]
30
