--TEST--
xml_parse_into_struct(): handlers editing $values and $index during the parse
--EXTENSIONS--
xml
--FILE--
<?php

$parser = xml_parser_create();
xml_set_character_data_handler($parser, function ($parser, $data) {
    global $values;
    $last = array_key_last($values);
    if ($last !== null && $values[$last]['type'] === 'cdata') {
        $values[$last]['value'] = 42;
    }
});
var_dump(xml_parse_into_struct($parser, '<a><b/>x&amp;y</a>', $values));

$parser = xml_parser_create();
$copy = null;
xml_set_element_handler($parser, function ($parser, $name) {
    global $index, $copy;
    if ($name === 'B') {
        $copy = $index['A'];
    }
}, null);
xml_parse_into_struct($parser, '<r><a/><b/><a/></r>', $values, $index);
echo json_encode($copy), "\n";
echo json_encode($index['A']), "\n";

$parser = xml_parser_create();
xml_set_element_handler($parser, function ($parser, $name) {
    global $index;
    if ($name === 'B') {
        $index['A'] = 'not an array';
    }
}, null);
xml_parse_into_struct($parser, '<r><a/><b/><a/></r>', $values, $index);
var_dump($index['A']);

?>
--EXPECT--
int(1)
[1]
[1,3]
string(12) "not an array"
