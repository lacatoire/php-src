--TEST--
Collator::compare() compares valid UTF-8 directly and still rejects invalid UTF-8
--EXTENSIONS--
intl
--FILE--
<?php
$collator = new Collator('en_US');

var_dump($collator->compare('Catherine', 'Catalina'));
var_dump($collator->compare('abc', 'ABC'));
var_dump($collator->compare('é', 'e'));
var_dump($collator->compare('é', 'f'));
var_dump($collator->compare('', ''));
var_dump($collator->compare("a\xFF", 'b'));
var_dump(intl_get_error_message());
var_dump($collator->compare('a', "b\xC3"));
var_dump(intl_get_error_message());
?>
--EXPECT--
int(1)
int(-1)
int(1)
int(-1)
int(0)
bool(false)
string(84) "Collator::compare(): Error converting first argument to UTF-16: U_INVALID_CHAR_FOUND"
bool(false)
string(85) "Collator::compare(): Error converting second argument to UTF-16: U_INVALID_CHAR_FOUND"
