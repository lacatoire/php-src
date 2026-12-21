--TEST--
The alias of an internal class is not kept in a cached script
--EXTENSIONS--
opcache
--FILE--
<?php
$dir = __DIR__ . '/internal_class_alias';
mkdir($dir);
file_put_contents("$dir/index.php", <<<'PHP'
<?php
class UserClass
{
    const ATOM = 'user';

    public static function getLastErrors(): string
    {
        return 'user';
    }
}
class_alias($_GET['class'], 'AliasedClass');
require __DIR__ . '/cached.php';
PHP);
file_put_contents("$dir/cached.php", <<<'PHP'
<?php
class Child extends AliasedClass
{
}
function readAlias()
{
    var_dump(AliasedClass::ATOM);
    var_dump(AliasedClass::getLastErrors());
}
readAlias();
var_dump(get_parent_class('Child'));
PHP);

require __DIR__ . '/php_cli_server.inc';
$ini = '-d opcache.enable=1 -d opcache.enable_cli=1 -d opcache.file_update_protection=0 -d opcache.jit=disable';
$ext = ini_get('extension_dir');
if (file_exists($ext . DIRECTORY_SEPARATOR . (PHP_OS_FAMILY === 'Windows' ? 'php_opcache.dll' : 'opcache.so'))) {
    $ini .= ' -d extension_dir=' . $ext . ' -d zend_extension=opcache';
}
php_cli_server_start($ini);
foreach (['DateTime', 'UserClass', 'DateTime'] as $class) {
    echo "== $class\n";
    echo file_get_contents('http://' . PHP_CLI_SERVER_ADDRESS . '/internal_class_alias/index.php?class=' . $class);
}
?>
--CLEAN--
<?php
$dir = __DIR__ . '/internal_class_alias';
@unlink("$dir/index.php");
@unlink("$dir/cached.php");
@rmdir($dir);
?>
--EXPECT--
== DateTime
string(13) "Y-m-d\TH:i:sP"
bool(false)
string(8) "DateTime"
== UserClass
string(4) "user"
string(4) "user"
string(9) "UserClass"
== DateTime
string(13) "Y-m-d\TH:i:sP"
bool(false)
string(8) "DateTime"
