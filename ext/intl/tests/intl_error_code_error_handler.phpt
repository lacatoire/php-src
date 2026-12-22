--TEST--
The intl error code is kept when the error handler calls intl
--EXTENSIONS--
intl
--FILE--
<?php
set_error_handler(function (int $level, string $message): bool {
    normalizer_normalize("a");
    return true;
});
ini_set("intl.error_level", (string) E_WARNING);
normalizer_normalize("\xff");
echo intl_error_name(intl_get_error_code()), "\n";
?>
--EXPECT--
U_INVALID_CHAR_FOUND
