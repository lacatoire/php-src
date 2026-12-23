--TEST--
exec() and passthru() when signals interrupt the read
--EXTENSIONS--
pcntl
posix
--FILE--
<?php
pcntl_signal(SIGCHLD, function () {}, false);
foreach (['exec', 'passthru'] as $function) {
    foreach ([200, 400, 600] as $delay) {
        if (pcntl_fork() === 0) {
            usleep($delay * 1000);
            posix_kill(getmypid(), SIGKILL);
        }
    }
    $last = $function('echo first; sleep 1; echo second; exit 0');
    var_dump($last);
    while (pcntl_wait($status, WNOHANG) > 0);
}
?>
--EXPECT--
string(6) "second"
first
second
NULL
