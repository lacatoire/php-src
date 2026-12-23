--TEST--
ftp_mdtm() with a time zone whose standard offset has changed
--EXTENSIONS--
ftp
--SKIPIF--
<?php
if (!file_exists('/usr/share/zoneinfo/Europe/Istanbul')) die('skip needs the system time zone database');
?>
--ENV--
TZ=Europe/Istanbul
--FILE--
<?php
$server = <<<'CODE'
$socket = stream_socket_server('tcp://127.0.0.1:0');
echo stream_socket_get_name($socket, false), "
";
for ($i = 0; $i < 2; $i++) {
    $client = stream_socket_accept($socket);
    fwrite($client, "220 ok
");
    while (($line = fgets($client)) !== false) {
        fwrite($client, match (substr($line, 0, 4)) {
            'USER' => "331 ok
",
            'PASS' => "230 ok
",
            'CWD ' => "550 no
",
            'SIZE' => "213 5
",
            'MDTM' => "213 20150115120000
",
            default => "200 ok
",
        });
    }
}
CODE;
$process = proc_open([PHP_BINARY, '-n', '-r', $server], [1 => ['pipe', 'w']], $pipes);
$address = trim(fgets($pipes[1]));
echo gmdate('Y-m-d H:i', filemtime("ftp://$address/file")), "
";
$ftp = ftp_connect(...explode(':', $address));
ftp_login($ftp, 'user', 'pass');
echo gmdate('Y-m-d H:i', ftp_mdtm($ftp, 'file')), "
";
ftp_close($ftp);
?>
--EXPECT--
2015-01-15 12:00
2015-01-15 12:00
