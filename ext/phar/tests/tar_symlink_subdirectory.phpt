--TEST--
Reading a symbolic link of a tar does not change its name
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
function entry(string $name, string $type, string $link, string $data): string
{
    $header = pack('a100a8a8a8a12a12A8a1a100a6a2a247', $name, '0000644', '0000000', '0000000',
        sprintf('%011o', strlen($data)), '00000000000', '', $type, $link, 'ustar', '00', '');
    $checksum = sprintf("%06o\0 ", array_sum(unpack('C*', $header)));
    return substr_replace($header, $checksum, 148, 8) . ($data === '' ? '' : str_pad($data, 512, "\0"));
}
$file = __DIR__ . '/tar_symlink_subdirectory.tar';
file_put_contents($file, entry('dir/target', '0', '', 'hello') . entry('dir/link', '2', 'target', '') . str_repeat("\0", 1024));
$archive = new PharData($file);
var_dump($archive['dir/link']->getContent());
var_dump($archive['dir/link']->getContent());
var_dump(filesize("phar://$file/dir/link"));
var_dump(file_get_contents("phar://$file/dir/link"));
$archive['new'] = 'x';
var_dump(substr_count(file_get_contents($file), "dir/link\0"));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/tar_symlink_subdirectory.tar');
?>
--EXPECT--
string(5) "hello"
string(5) "hello"
int(5)
string(5) "hello"
int(1)
