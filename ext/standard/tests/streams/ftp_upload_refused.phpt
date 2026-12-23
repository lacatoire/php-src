--TEST--
fclose() and file_put_contents() when the FTP server refuses the upload
--FILE--
<?php
$server = <<<'CODE'
$control = stream_socket_server('tcp://127.0.0.1:0');
$passive = stream_socket_server('tcp://127.0.0.1:0');
echo stream_socket_get_name($control, false), "\n";
$port = (int) substr(strrchr(stream_socket_get_name($passive, false), ':'), 1);
$pasv = sprintf('227 ok (127,0,0,1,%d,%d)', $port >> 8, $port & 255);
$replies = ['USER' => '230 in', 'TYPE' => '200 ok', 'PASV' => $pasv, 'QUIT' => '221 bye'];
while ($client = stream_socket_accept($control)) {
    fwrite($client, "220 hi\r\n");
    while ($line = fgets($client)) {
        $command = substr($line, 0, 4);
        if ($command === 'STOR') {
            $data = stream_socket_accept($passive);
            fwrite($client, "150 go\r\n");
            stream_get_contents($data);
            fclose($data);
            fwrite($client, "552 Quota exceeded\r\n");
        } else {
            @fwrite($client, ($replies[$command] ?? '550 no') . "\r\n");
        }
    }
}
CODE;
$process = proc_open([PHP_BINARY, '-n', '-r', $server], [1 => ['pipe', 'w']], $pipes);
$url = 'ftp://' . trim(fgets($pipes[1])) . '/file';
$handle = fopen($url, 'w');
fwrite($handle, 'abc');
var_dump(fclose($handle));
var_dump(file_put_contents($url, 'abc'));
proc_terminate($process);
?>
--EXPECTF--
Warning: fclose(): FTP server error 552:552 Quota exceeded
 in %s on line %d
bool(false)

Warning: file_put_contents(): FTP server error 552:552 Quota exceeded
 in %s on line %d
bool(false)
