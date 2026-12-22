--TEST--
debug_zval_dump(): an output callback releases the reference being dumped
--FILE--
<?php
class Logger {
    public $pending;
    public $strings = [];

    public function flush(string $data): string {
        unset($this->pending);
        // Reuse the memory of the reference
        for ($i = 0; $i < 10; $i++) {
            $this->strings[] = str_repeat('y', 6);
        }
        return $data;
    }
}

function createLogger(): Logger {
    $logger = new Logger();
    $value = str_repeat('x', 9);
    $logger->pending = &$value;
    return $logger;
}

// The buffer is flushed at each possible position of the dump
for ($length = 3900; $length < 4096; $length++) {
    $logger = createLogger();
    ob_start();
    ob_start([$logger, 'flush'], 4096);
    echo str_repeat('.', $length);
    debug_zval_dump($logger);
    ob_end_flush();
    $output = ob_get_clean();
    if (str_contains($output, 'reference refcount') && !str_contains($output, 'string(9) "xxxxxxxxx"')) {
        echo $length, ltrim($output, '.');
    }
}
echo "Done\n";
?>
--EXPECT--
Done
