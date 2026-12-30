--TEST--
The entry of mail.log is one line long without additional headers
--INI--
sendmail_path="cat > /dev/null"
mail.log={PWD}/mail_log_folded_address.log
--SKIPIF--
<?php
if (PHP_OS_FAMILY === 'Windows') die('skip sendmail_path is not used on Windows');
?>
--FILE--
<?php
$log = __DIR__ . '/mail_log_folded_address.log';
mail("ops@example.com,\r\n dev@example.com", "A\r\n subject", 'Body');
echo file_get_contents($log);
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/mail_log_folded_address.log');
?>
--EXPECTF--
[%s] mail() on [%s:%d]: To: ops@example.com,   dev@example.com -- Headers:  -- Subject: A   subject
