--TEST--
deflate_init(), inflate_init(): __toString() changes the dictionary array
--EXTENSIONS--
zlib
--FILE--
<?php
class Word {
    public function __toString(): string {
        global $dictionary;
        for ($i = 0; $i < 100; $i++) {
            $dictionary[] = "x$i";
        }
        return "abc";
    }
}

foreach (['deflate_init', 'inflate_init'] as $function) {
    $dictionary = [new Word(), "one", "two"];
    var_dump($function(ZLIB_ENCODING_DEFLATE, ["dictionary" => &$dictionary]));
}
?>
--EXPECTF--
object(DeflateContext)#%d (0) {
}
object(InflateContext)#%d (0) {
}
