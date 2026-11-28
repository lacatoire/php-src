--TEST--
xml_parse_into_struct(): numeric tag names are stored as integer keys in $index
--EXTENSIONS--
xml
--FILE--
<?php

$parser = xml_parser_create();
xml_parser_set_option($parser, XML_OPTION_SKIP_TAGSTART, 1);
xml_parse_into_struct($parser, '<a1><a2/></a1>', $values, $index);
var_dump(array_keys($index), isset($index[1]), isset($index['1']), $index[2]);

?>
--EXPECT--
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
bool(true)
bool(true)
array(1) {
  [0]=>
  int(1)
}
