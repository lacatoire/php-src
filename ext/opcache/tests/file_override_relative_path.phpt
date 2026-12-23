--TEST--
opcache.enable_file_override with a relative path
--EXTENSIONS--
opcache
--INI--
opcache.enable=1
opcache.enable_cli=1
opcache.file_update_protection=0
opcache.enable_file_override=1
--FILE--
<?php
$directory = __DIR__ . '/file_override_relative_path';
mkdir($directory);
file_put_contents("$directory/helper.inc", '<?php');
file_put_contents("$directory/main.inc", '<?php
include "helper.inc";
var_dump(opcache_is_script_cached(__DIR__ . "/helper.inc"));
var_dump(file_exists("helper.inc"), is_file("helper.inc"), is_readable("helper.inc"));
var_dump(file_exists(__DIR__ . "/helper.inc"));');
chdir(__DIR__);
include "$directory/main.inc";
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/file_override_relative_path/helper.inc');
@unlink(__DIR__ . '/file_override_relative_path/main.inc');
@rmdir(__DIR__ . '/file_override_relative_path');
?>
--EXPECT--
bool(true)
bool(false)
bool(false)
bool(false)
bool(true)
