--TEST--
A magic regex that hits a PCRE limit does not match
--EXTENSIONS--
fileinfo
--INI--
pcre.jit=0
pcre.backtrack_limit=100
--FILE--
<?php
$file = __DIR__ . '/finfo_regex_pcre_limit.magic';
foreach (["0\tregex\t(a+)+$\tX\n", "0\tstring\taaa\tS\n>0\tregex\t(a+)+$\tX\n"] as $rules) {
    file_put_contents($file, $rules);
    $finfo = new finfo(FILEINFO_NONE, $file);
    var_dump($finfo->buffer(str_repeat('a', 30) . "c\n"), preg_last_error_msg());
}
?>
--CLEAN--
<?php
unlink(__DIR__ . '/finfo_regex_pcre_limit.magic');
?>
--EXPECT--
string(10) "ASCII text"
string(25) "Backtrack limit exhausted"
string(1) "S"
string(25) "Backtrack limit exhausted"
