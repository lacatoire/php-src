--TEST--
deflate_init(): the dictionary option is rejected with ZLIB_ENCODING_GZIP
--EXTENSIONS--
zlib
--FILE--
<?php
foreach (['dictionary', ['some', 'words'], []] as $dictionary) {
    try {
        var_dump(deflate_init(ZLIB_ENCODING_GZIP, ['dictionary' => $dictionary]));
    } catch (Throwable $e) {
        echo $e::class, ': ', $e->getMessage(), "\n";
    }
}
?>
--EXPECTF--
ValueError: deflate_init(): "dictionary" option cannot be used with ZLIB_ENCODING_GZIP
ValueError: deflate_init(): "dictionary" option cannot be used with ZLIB_ENCODING_GZIP
object(DeflateContext)#%d (0) {
}
