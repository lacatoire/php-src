--TEST--
lchown(), lchgrp(): file:// URLs act on the link, not on its target
--SKIPIF--
<?php
if (substr(PHP_OS, 0, 3) == 'WIN') die('skip not for Windows');
if (!function_exists('lchown')) die('skip lchown() is not available');
?>
--FILE--
<?php
$link = __DIR__ . '/lchown_lchgrp_file_url_link';
symlink(__DIR__ . '/lchown_lchgrp_file_url_missing', $link);

var_dump(lchown($link, fileowner(__FILE__)));
var_dump(lchown("file://$link", fileowner(__FILE__)));
var_dump(lchgrp($link, filegroup(__FILE__)));
var_dump(lchgrp("file://$link", filegroup(__FILE__)));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/lchown_lchgrp_file_url_link');
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
bool(true)
