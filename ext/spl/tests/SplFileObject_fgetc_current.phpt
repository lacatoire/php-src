--TEST--
SplFileObject::key() after current() and fgetc()
--FILE--
<?php
$file = new SplTempFileObject();
$file->fwrite("a1\nb2\nc3\nd4\n");
foreach ([0, SplFileObject::READ_CSV] as $flags) {
    $file->setFlags($flags);
    $file->rewind();
    $file->current();
    var_dump($file->fgetc(), $file->key());
    $file->current();
    var_dump($file->fgetc(), $file->key());
}
?>
--EXPECT--
string(1) "b"
int(1)
string(1) "c"
int(2)
string(1) "b"
int(1)
string(1) "c"
int(2)
