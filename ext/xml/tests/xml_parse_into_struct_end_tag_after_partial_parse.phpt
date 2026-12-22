--TEST--
xml_parse_into_struct(): end tags of elements opened by a previous xml_parse() call
--EXTENSIONS--
xml
--FILE--
<?php

$parser = xml_parser_create();
xml_parse($parser, '<root><x>', false);
var_dump(xml_parse_into_struct($parser, '</x></root>', $values));
foreach ($values as $value) {
    echo $value['tag'], ' ', $value['type'], ' ', $value['level'], "\n";
}

?>
--EXPECT--
int(1)
X close 0
ROOT close 0
