--TEST--
PDO MySQL: reading a lazy row after execute() with emulated prepares
--EXTENSIONS--
pdo_mysql
--SKIPIF--
<?php
require_once __DIR__ . '/inc/mysql_pdo_test.inc';
MySQLPDOTest::skip();
?>
--FILE--
<?php
require_once __DIR__ . '/inc/mysql_pdo_test.inc';
$db = MySQLPDOTest::factory();
foreach ([true, false] as $emulate) {
    $db->setAttribute(PDO::ATTR_EMULATE_PREPARES, $emulate);
    $stmt = $db->prepare('SELECT 1 AS a');
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_LAZY);
    $stmt->execute();
    $value = $row->a;
    $stmt->fetch(PDO::FETCH_LAZY);
    echo gettype($value), ' ', $row->a, "\n";
}
?>
--EXPECT--
NULL 1
NULL 1
