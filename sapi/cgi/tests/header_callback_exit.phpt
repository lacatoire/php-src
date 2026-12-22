--TEST--
The headers are sent when the callback of header_register_callback() ends with exit() or an exception
--CGI--
--INI--
display_errors=0
log_errors=0
--FILE--
<?php
header("X-Test: value");
http_response_code(202);
header_register_callback(function () {
    exit;
});
?>
--EXPECTHEADERS--
X-Test: value
Status: 202 Accepted
--EXPECT--

