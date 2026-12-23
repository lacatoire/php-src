--TEST--
fgetcsv() with a doubled enclosure or an escaped one split by $length
--FILE--
<?php
$handle = fopen('php://memory', 'w+');
fwrite($handle, "\"xx\"\"b,c\",d\n\"xx\\\"b,c\",d\n");
foreach ([4, 5, 6] as $length) {
    rewind($handle);
    echo "length $length\n";
    while (($fields = fgetcsv($handle, $length, ',', '"', '\\')) !== false) {
        echo json_encode($fields), "\n";
    }
}
// the enclosure really ends the field at the cut
ftruncate($handle, 0);
rewind($handle);
fwrite($handle, '"xx",d');
rewind($handle);
echo json_encode(fgetcsv($handle, 4, ',', '"', '')), "\n";
echo json_encode(fgetcsv($handle, 4, ',', '"', '')), "\n";
?>
--EXPECT--
length 4
["xx\"b,c","d"]
["xx\\\"b,c","d"]
length 5
["xx\"b,c","d"]
["xx\\\"b,c","d"]
length 6
["xx\"b,c","d"]
["xx\\\"b,c","d"]
["xx"]
["","d"]
