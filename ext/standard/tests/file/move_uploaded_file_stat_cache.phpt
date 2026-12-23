--TEST--
move_uploaded_file() clears the stat cache
--INI--
upload_tmp_dir={PWD}
--POST_RAW--
Content-Type: multipart/form-data; boundary=b0
--b0
Content-Disposition: form-data; name="file"; filename="a"

0123456789
--b0--
--FILE--
<?php
$target = __DIR__ . '/move_uploaded_file_stat_cache.txt';
file_put_contents($target, 'old');
var_dump(is_file($target));
var_dump(move_uploaded_file($_FILES['file']['tmp_name'], $target));
var_dump(filesize($target));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/move_uploaded_file_stat_cache.txt');
?>
--EXPECT--
bool(true)
bool(true)
int(10)
