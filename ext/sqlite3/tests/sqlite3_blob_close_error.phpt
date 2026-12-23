--TEST--
fclose() of a blob stream returns false when the commit fails
--EXTENSIONS--
sqlite3
pdo_sqlite
--FILE--
<?php
$file = __DIR__ . '/sqlite3_blob_close_error.db';
$writer = new SQLite3($file);
$writer->exec("CREATE TABLE t (b BLOB); INSERT INTO t VALUES ('old'), ('old')");
$reader = new SQLite3($file);
$result = $reader->query('SELECT b FROM t');
$result->fetchArray();
$stream = $writer->openBlob('t', 'b', 1, 'main', SQLITE3_OPEN_READWRITE);
var_dump(fwrite($stream, 'new'), fclose($stream));
$pdo = new Pdo\Sqlite("sqlite:$file", options: [PDO::ATTR_TIMEOUT => 0]);
$stream = $pdo->openBlob('t', 'b', 1, 'main', Pdo\Sqlite::OPEN_READWRITE);
var_dump(fwrite($stream, 'new'), fclose($stream));
$result->finalize();
var_dump($reader->querySingle('SELECT b FROM t'));
$stream = $writer->openBlob('t', 'b', 1, 'main', SQLITE3_OPEN_READWRITE);
var_dump(fwrite($stream, 'new'), fclose($stream));
var_dump($reader->querySingle('SELECT b FROM t'));
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/sqlite3_blob_close_error.db');
?>
--EXPECT--
int(3)
bool(false)
int(3)
bool(false)
string(3) "old"
int(3)
bool(true)
string(3) "new"
