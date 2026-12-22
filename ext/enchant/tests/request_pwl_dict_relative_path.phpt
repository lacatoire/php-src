--TEST--
enchant_broker_request_pwl_dict(): a relative path does not depend on a later chdir()
--EXTENSIONS--
enchant
--FILE--
<?php
$directory = __DIR__ . '/request_pwl_dict_relative_path';
mkdir($directory);
mkdir("$directory/other");
chdir($directory);
file_put_contents('words.txt', "elephpant\n");

$dictionary = enchant_broker_request_pwl_dict(enchant_broker_init(), 'words.txt');
var_dump(enchant_dict_check($dictionary, 'elephpant'));

chdir("$directory/other");
enchant_dict_add($dictionary, 'added');

var_dump(file_get_contents("$directory/words.txt"));
var_dump(file_exists("$directory/other/words.txt"));
?>
--CLEAN--
<?php
$directory = __DIR__ . '/request_pwl_dict_relative_path';
@unlink("$directory/other/words.txt");
@unlink("$directory/words.txt");
@rmdir("$directory/other");
@rmdir($directory);
?>
--EXPECT--
bool(true)
string(16) "elephpant
added
"
bool(false)
