--TEST--
The umask is restored after a fatal error during a rename to another filesystem
--SKIPIF--
<?php
include "skipif.inc";
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
if (PHP_ZTS) die('skip the umask is not changed on ZTS');
if (!function_exists('posix_geteuid') || posix_geteuid() === 0) die('skip needs a user other than root');
if (!is_writable('/dev/shm') || stat('/dev/shm')['dev'] === stat(__DIR__)['dev']) die('skip needs /dev/shm on another filesystem');
?>
--FILE--
<?php
include "php_cli_server.inc";
$server = php_cli_server_start('
if ($_SERVER["REQUEST_URI"] === "/rename") {
    set_error_handler(function () {
        trigger_error("stop", E_USER_ERROR);
    });
    touch("source");
    chmod("source", 0);
    // the source cannot be read, the warning runs the handler during the copy
    rename("source", "/dev/shm/rename_umask_fatal");
}
touch("new");
printf("%o\n", fileperms("new"));
unlink("new");');
$url = 'http://' . PHP_CLI_SERVER_ADDRESS;
$before = file_get_contents($url);
file_get_contents("$url/rename", false, stream_context_create(['http' => ['ignore_errors' => true]]));
var_dump(file_get_contents($url) === $before);
unlink("{$server->docRoot}/source");
?>
--EXPECT--
bool(true)
