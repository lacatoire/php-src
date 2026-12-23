--TEST--
FILTER_FLAG_EMAIL_UNICODE accepts combining marks
--EXTENSIONS--
filter
--FILE--
<?php
foreach (['कमल@example.com', 'प्रिया@example.com', '"प्रिया"@example.com', 'สมศรี.ดี@example.com'] as $email) {
    var_dump(filter_var($email, FILTER_VALIDATE_EMAIL, FILTER_FLAG_EMAIL_UNICODE) === $email);
}
var_dump(filter_var('प्रिया@example.com', FILTER_VALIDATE_EMAIL));
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
bool(false)
