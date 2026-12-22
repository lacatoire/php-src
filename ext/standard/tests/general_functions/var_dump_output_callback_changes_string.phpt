--TEST--
var_dump(), debug_zval_dump(): an output callback changes the string being dumped
--FILE--
<?php
class Logger {
    public ?string $pending;
    public $untyped = 1;

    public function __construct() {
        $this->pending = str_repeat('x', 9);
    }

    public function flush(string $data): string {
        $this->pending = null;
        unset($this->untyped);
        return $data;
    }
}

// The buffer is flushed at each possible position of the dump
foreach (['var_dump', 'debug_zval_dump'] as $dump) {
    for ($length = 3900; $length < 4096; $length++) {
        $logger = new Logger();
        ob_start();
        ob_start([$logger, 'flush'], 4096);
        echo str_repeat('.', $length);
        $dump($logger);
        ob_end_flush();
        ob_end_clean();
    }
}
echo "Done\n";
?>
--EXPECT--
Done
