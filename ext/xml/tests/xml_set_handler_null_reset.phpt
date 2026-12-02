--TEST--
xml_set_*_handler() with null brings the parser back to its initial state
--EXTENSIONS--
xml
--FILE--
<?php

function run(bool $reset): array {
    $out = [];
    $parser = xml_parser_create();
    xml_set_default_handler($parser, function ($parser, $data) use (&$out) {
        $out[] = $data;
    });
    if ($reset) {
        xml_set_character_data_handler($parser, null);
        xml_set_element_handler($parser, null, null);
        xml_set_processing_instruction_handler($parser, null);
    }
    xml_parse($parser, '<?pi data?><a>hi &amp; bye</a>', true);
    return $out;
}
echo json_encode(run(false)), "\n", json_encode(run(true)), "\n";

echo "Default handler:\n";
$parser = xml_parser_create();
xml_set_character_data_handler($parser, function ($parser, $data) {
    echo "[$data]";
});
xml_set_default_handler($parser, null);
xml_parse($parser, '<!DOCTYPE a [<!ENTITY e "EE">]><a>x&e;y</a>', true);
echo "\n";

echo "External entity reference handler:\n";
$parser = xml_parser_create();
xml_set_external_entity_ref_handler($parser, null);
var_dump(xml_parse($parser, '<!DOCTYPE r [<!ENTITY e SYSTEM "e.xml">]><r>a&e;b</r>', true), xml_get_error_code($parser));

?>
--EXPECT--
["<?pi data?>","<a>","hi ","&amp;"," bye","<\/a>"]
["<?pi data?>","<a>","hi ","&amp;"," bye","<\/a>"]
Default handler:
[x][EE][y]
External entity reference handler:
int(1)
int(0)
