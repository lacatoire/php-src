--TEST--
FPM: Priority of the messages sent to syslog
--SKIPIF--
<?php
require_once "tester.inc";
if (!FPM\Tester::findExecutable()) die('skip php-fpm binary not found');
if (posix_geteuid() !== 0 || file_exists('/dev/log')) die('skip needs root and a system without syslog');
?>
--FILE--
<?php
require_once "tester.inc";
$config = __DIR__ . '/syslog-priority.conf';
file_put_contents($config, <<<'EOT'
[global]
error_log = syslog
log_level = notice
daemonize = no
[unconfined]
user = nobody
listen = 127.0.0.1:0
pm = static
pm.max_children = 0
EOT);
$syslog = stream_socket_server('udg:///dev/log', $errno, $error, STREAM_SERVER_BIND);
exec(FPM\Tester::findExecutable() . " -n -R -y $config 2>/dev/null");
stream_set_blocking($syslog, false);
while (($message = stream_socket_recvfrom($syslog, 8192)) !== '' && $message !== false) {
    preg_match('/^<(\d+)>.*?(\[(?:ALERT|ERROR)\].*)/s', $message, $match);
    echo 'severity ', $match[1] & 7, ': ', trim($match[2]), "\n";
}
?>
--CLEAN--
<?php
@unlink('/dev/log');
@unlink(__DIR__ . '/syslog-priority.conf');
?>
--EXPECT--
severity 1: [ALERT] [pool unconfined] pm.max_children must be a positive value
severity 3: [ERROR] failed to post process the configuration
severity 3: [ERROR] FPM initialization failed
