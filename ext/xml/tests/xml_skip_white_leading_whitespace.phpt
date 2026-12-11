--TEST--
XML_OPTION_SKIP_WHITE keeps the leading whitespace of text that is not whitespace-only
--EXTENSIONS--
xml
--FILE--
<?php
foreach (['<n> Emile</n>', "<n> \u{c9}mile</n>", '<n> &amp; co</n>', '<n> <![CDATA[x]]></n>', '<n>  </n>', '<n> a <b/> </n>'] as $xml) {
    $parser = xml_parser_create();
    xml_parser_set_option($parser, XML_OPTION_SKIP_WHITE, 1);
    xml_parse_into_struct($parser, $xml, $values);
    echo json_encode($values, JSON_UNESCAPED_UNICODE), "\n";
}
?>
--EXPECT--
[{"tag":"N","type":"complete","level":1,"value":" Emile"}]
[{"tag":"N","type":"complete","level":1,"value":" Émile"}]
[{"tag":"N","type":"complete","level":1,"value":" & co"}]
[{"tag":"N","type":"complete","level":1,"value":" x"}]
[{"tag":"N","type":"complete","level":1}]
[{"tag":"N","type":"open","level":1,"value":" a "},{"tag":"B","type":"complete","level":2},{"tag":"N","type":"close","level":1}]
