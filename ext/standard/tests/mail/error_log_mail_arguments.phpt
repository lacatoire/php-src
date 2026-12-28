--TEST--
error_log() with message type 1 prepares its arguments like mail()
--INI--
sendmail_path={MAIL:{PWD}/error_log_mail_arguments.out}
mail.add_x_header=0
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip not for Windows');
?>
--FILE--
<?php
$file = __DIR__ . '/error_log_mail_arguments.out';

function show(string $file): void
{
    echo str_replace("\r", '\r', file_get_contents($file)), "--\n";
    unlink($file);
}

var_dump(error_log('Body', 1, "ops@example.com\n"));
show($file);
var_dump(error_log('Body', 1, 'ops@example.com', "From: app@example.com\r\n"));
show($file);
var_dump(error_log('Body', 1, 'ops@example.com', ''));
show($file);
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/error_log_mail_arguments.out');
?>
--EXPECT--
bool(true)
To: ops@example.com\r
Subject: PHP error_log message\r
\r
Body\r
--
bool(true)
To: ops@example.com\r
Subject: PHP error_log message\r
From: app@example.com\r
\r
Body\r
--
bool(true)
To: ops@example.com\r
Subject: PHP error_log message\r
\r
Body\r
--
