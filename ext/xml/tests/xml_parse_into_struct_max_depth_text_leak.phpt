--TEST--
xml_parse_into_struct(): text at the maximum depth does not leak
--EXTENSIONS--
xml
--FILE--
<?php

$xml = str_repeat('<a>', 255) . '<z><c/>text</z>' . str_repeat('</a>', 255);
$parser = xml_parser_create();
var_dump(xml_parse_into_struct($parser, $xml, $values));
echo "Done\n";

?>
--EXPECTF--
Warning: xml_parse_into_struct(): Maximum depth exceeded - Results truncated in %s on line %d

Warning: xml_parse_into_struct(): Maximum depth exceeded - Results truncated in %s on line %d
int(1)
Done
