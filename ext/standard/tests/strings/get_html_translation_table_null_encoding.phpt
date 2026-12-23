--TEST--
get_html_translation_table() uses default_charset for a null encoding
--FILE--
<?php
ini_set('default_charset', 'ISO-8859-1');
var_dump(count(get_html_translation_table(HTML_ENTITIES)));
var_dump(count(get_html_translation_table(HTML_ENTITIES, encoding: null)));
var_dump((new ReflectionParameter('get_html_translation_table', 'encoding'))->getDefaultValue());
?>
--EXPECT--
int(101)
int(101)
NULL
