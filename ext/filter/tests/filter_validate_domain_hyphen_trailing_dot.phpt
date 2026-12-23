--TEST--
FILTER_FLAG_HOSTNAME refuses a final hyphen before a trailing dot
--EXTENSIONS--
filter
--FILE--
<?php
foreach (['example.com-', 'example.com-.', 'exam-ple.com.'] as $name) {
    var_dump(filter_var($name, FILTER_VALIDATE_DOMAIN, FILTER_FLAG_HOSTNAME));
}
var_dump(filter_var('http://example.com-./', FILTER_VALIDATE_URL));
?>
--EXPECT--
bool(false)
bool(false)
string(13) "exam-ple.com."
bool(false)
