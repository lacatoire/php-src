--TEST--
PDO SQLite: reading a lazy row after execute() changed the number of columns
--EXTENSIONS--
pdo_sqlite
--FILE--
<?php
$db = new PDO('sqlite::memory:');
$db->exec('CREATE TABLE t (a)');
$db->exec('INSERT INTO t VALUES (1)');
$stmt = $db->prepare('SELECT * FROM t');
$stmt->execute();
$row = $stmt->fetch(PDO::FETCH_LAZY);
$db->exec('ALTER TABLE t ADD b');
$stmt->execute();
var_dump($row->a, isset($row->a), $row['a'], $stmt->getColumnMeta(1)['name']);
print_r($row);
?>
--EXPECT--
int(1)
bool(true)
int(1)
string(1) "b"
PDORow Object
(
    [queryString] => SELECT * FROM t
    [a] => 1
    [b] => 
)
