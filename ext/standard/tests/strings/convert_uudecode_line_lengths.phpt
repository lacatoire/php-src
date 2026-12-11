--TEST--
convert_uudecode(): lines shorter than 45 bytes and CRLF line endings
--FILE--
<?php
// Concatenated encoded chunks, the zero-length line only at the end
$data = str_repeat('a', 60);
$enc = substr(convert_uuencode(substr($data, 0, 30)), 0, -2)
     . substr(convert_uuencode(substr($data, 30)), 0, -2) . "`\n";
var_dump(convert_uudecode($enc) === $data);

// Line lengths that are not a multiple of 3 in the middle of the input
$data = 'abcde' . 'fghijklmn' . 'o';
$enc = substr(convert_uuencode('abcde'), 0, -2)
     . substr(convert_uuencode('fghijklmn'), 0, -2)
     . substr(convert_uuencode('o'), 0, -2) . "`\n";
var_dump(convert_uudecode($enc) === $data);

// CRLF line endings
foreach ([1, 44, 45, 46, 100, 200] as $length) {
    $data = str_repeat('A', $length);
    $enc = str_replace("\n", "\r\n", convert_uuencode($data));
    var_dump(convert_uudecode($enc) === $data);
}

// Unchanged behavior
var_dump(convert_uudecode(convert_uuencode('test')));
var_dump(convert_uudecode(convert_uuencode(str_repeat('A', 100))) === str_repeat('A', 100));
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
bool(true)
string(4) "test"
bool(true)
