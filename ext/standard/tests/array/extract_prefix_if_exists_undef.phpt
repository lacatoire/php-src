--TEST--
extract() with EXTR_PREFIX_IF_EXISTS and an undefined variable
--FILE--
<?php
function extractUndefined(array $values, int $flags)
{
    $count = extract($values, $flags, 'p');
    return [$count, $a ?? 'unset', $p_a ?? 'unset'];
}
function extractDefined(array $values, int $flags)
{
    $a = 'old';
    $count = extract($values, $flags, 'p');
    return [$count, $a, $p_a ?? 'unset'];
}
foreach ([EXTR_PREFIX_IF_EXISTS, EXTR_PREFIX_IF_EXISTS | EXTR_REFS] as $flags) {
    echo json_encode(extractUndefined(['a' => 'new'], $flags)), "\n";
    echo json_encode(extractDefined(['a' => 'new'], $flags)), "\n";
}
?>
--EXPECT--
[0,"unset","unset"]
[1,"old","new"]
[0,"unset","unset"]
[1,"old","new"]
