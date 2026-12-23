--TEST--
posix_get_last_error() after an unknown name or id
--EXTENSIONS--
posix
--FILE--
<?php
foreach (['posix_getgrnam' => 'nosuchgroup', 'posix_getgrgid' => 987654, 'posix_getpwnam' => 'nosuchuser', 'posix_getpwuid' => 987654] as $function => $argument) {
    @mkdir(__DIR__); // fails: File exists
    var_dump($function($argument), posix_get_last_error());
}
?>
--EXPECT--
bool(false)
int(0)
bool(false)
int(0)
bool(false)
int(0)
bool(false)
int(0)
