--TEST--
Processing instruction without data reaches the handlers without "(null)" or false
--EXTENSIONS--
xml
--FILE--
<?php

$parser = xml_parser_create();
xml_set_default_handler($parser, function ($parser, $data) {
    var_dump($data);
});
xml_parse($parser, '<?foo?><r/>', true);

$parser = xml_parser_create();
xml_set_processing_instruction_handler($parser, function ($parser, $target, $data) {
    var_dump($target, $data);
});
xml_parse($parser, '<?foo?><r/>', true);

?>
--EXPECT--
string(7) "<?foo?>"
string(3) "<r>"
string(4) "</r>"
string(3) "foo"
string(0) ""
