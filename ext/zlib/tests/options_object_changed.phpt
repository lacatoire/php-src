--TEST--
Zlib options given as an object that an error handler changes
--EXTENSIONS--
zlib
--FILE--
<?php
function createOptions(): object {
    return (object) ['memory' => new stdClass, 'window' => 15, 'level' => 6];
}

set_error_handler(function (int $code, string $message) {
    global $options;
    echo $message, "\n";
    // The copy separates the property table, then the object drops the old one
    $copy = (array) $options;
    $options->added = 1;
    unset($copy);
    for ($i = 0; $i < 20; $i++) {
        $GLOBALS['fill'][] = ['level' => $i + 90, 'window' => $i + 90];
    }
    return true;
});

$options = createOptions();
var_dump(deflate_init(ZLIB_ENCODING_DEFLATE, $options) instanceof DeflateContext);

$options = (object) ['window' => new class { }, 'dictionary' => 'abc'];
try {
    var_dump(inflate_init(ZLIB_ENCODING_DEFLATE, $options));
} catch (ValueError $e) {
    echo $e->getMessage(), "\n";
}

$options = createOptions();
$stream = fopen('php://memory', 'w+');
var_dump(is_resource(stream_filter_append($stream, 'zlib.deflate', STREAM_FILTER_WRITE, $options)));
?>
--EXPECT--
Object of class stdClass could not be converted to int
bool(true)
Object of class class@anonymous could not be converted to int
zlib window size (logarithm) (1) must be within 8..15
Object of class stdClass could not be converted to int
bool(true)
