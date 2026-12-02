--TEST--
xml_parse() with a namespace whose URI is not valid
--EXTENSIONS--
xml
--FILE--
<?php
$xml = '<a xmlns:x="http://example.org/a b"><b/></a>';

foreach (['xml_parser_create', 'xml_parser_create_ns'] as $create) {
    $parser = $create();
    xml_set_start_namespace_decl_handler($parser, function () {});
    var_dump(xml_parse($parser, $xml, true), xml_get_error_code($parser));
}
?>
--EXPECT--
int(1)
int(0)
int(1)
int(0)
