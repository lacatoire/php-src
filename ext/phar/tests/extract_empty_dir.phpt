--TEST--
Phar::extractTo() creates empty directories
--EXTENSIONS--
phar
--INI--
phar.readonly=0
--FILE--
<?php
foreach (['phar' => 'Phar', 'zip' => 'PharData', 'tar' => 'PharData'] as $ext => $class) {
    $archive = new $class(__DIR__ . '/extract_empty_dir.' . $ext);
    $archive->addEmptyDir('one/cache');
    copy(__DIR__ . '/extract_empty_dir.' . $ext, __DIR__ . '/extract_empty_dir-copy.' . $ext);
    (new $class(__DIR__ . '/extract_empty_dir-copy.' . $ext))->extractTo(__DIR__ . '/extract_empty_dir-' . $ext);
    var_dump(is_dir(__DIR__ . '/extract_empty_dir-' . $ext . '/one/cache'));
}
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/extract_empty_dir.phar');
@unlink(__DIR__ . '/extract_empty_dir-copy.phar');
@unlink(__DIR__ . '/extract_empty_dir.zip');
@unlink(__DIR__ . '/extract_empty_dir-copy.zip');
@unlink(__DIR__ . '/extract_empty_dir.tar');
@unlink(__DIR__ . '/extract_empty_dir-copy.tar');
@rmdir(__DIR__ . '/extract_empty_dir-phar/one/cache');
@rmdir(__DIR__ . '/extract_empty_dir-phar/one');
@rmdir(__DIR__ . '/extract_empty_dir-phar');
@rmdir(__DIR__ . '/extract_empty_dir-zip/one/cache');
@rmdir(__DIR__ . '/extract_empty_dir-zip/one');
@rmdir(__DIR__ . '/extract_empty_dir-zip');
@rmdir(__DIR__ . '/extract_empty_dir-tar/one/cache');
@rmdir(__DIR__ . '/extract_empty_dir-tar/one');
@rmdir(__DIR__ . '/extract_empty_dir-tar');
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
