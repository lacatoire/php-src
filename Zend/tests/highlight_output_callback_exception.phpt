--TEST--
highlight_string(): an exception thrown by an output callback is not discarded
--SKIPIF--
<?php
if (PHP_SAPI !== 'cli') die('skip CLI only');
?>
--FILE--
<?php
ob_start();
ob_start(function ($buffer) {
    throw new RuntimeException("disk full");
}, 1);
try {
    highlight_string('<?php echo 1;');
    $result = "not thrown";
} catch (RuntimeException $e) {
    $result = $e->getMessage();
}
fwrite(STDOUT, "$result\n");

// The errors of the lexer are still ignored
ob_end_clean();
ob_end_clean();
var_dump(str_contains(highlight_string('<?php echo "\u{zz}"; /* unterminated', true), 'unterminated'));
?>
--EXPECT--
disk full
bool(true)
