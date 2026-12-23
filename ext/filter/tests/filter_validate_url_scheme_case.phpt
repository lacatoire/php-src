--TEST--
FILTER_VALIDATE_URL compares the scheme case-insensitively
--EXTENSIONS--
filter
--FILE--
<?php
foreach (['MAILTO:user@example.com', 'News:news.php.net', 'FILE:///tmp/test.c', 'OTHER:foo'] as $url) {
    var_dump(filter_var($url, FILTER_VALIDATE_URL));
}
?>
--EXPECT--
string(23) "MAILTO:user@example.com"
string(17) "News:news.php.net"
string(18) "FILE:///tmp/test.c"
bool(false)
