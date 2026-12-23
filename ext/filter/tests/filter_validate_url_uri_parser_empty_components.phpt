--TEST--
FILTER_VALIDATE_URL refuses an empty host or path with Uri\Rfc3986\Uri
--EXTENSIONS--
filter
--FILE--
<?php
$options = ['uri_parser_class' => Uri\Rfc3986\Uri::class];
foreach (['http://', 'https:///path', 'http://example.com', 'file:///tmp/test.c'] as $url) {
    var_dump(filter_var($url, FILTER_VALIDATE_URL, ['options' => $options]));
}
foreach (['http://example.com', 'http://example.com/'] as $url) {
    var_dump(filter_var($url, FILTER_VALIDATE_URL, ['options' => $options, 'flags' => FILTER_FLAG_PATH_REQUIRED]));
}
?>
--EXPECT--
bool(false)
bool(false)
string(18) "http://example.com"
string(18) "file:///tmp/test.c"
bool(false)
string(19) "http://example.com/"
