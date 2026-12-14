--TEST--
A day of the year after 31 is not reported as an invalid date
--FILE--
<?php
date_default_timezone_set('UTC');
foreach (['2024.197', '2024-031', '2024.366', '2023.366'] as $text) {
    echo date_create($text)->format('Y-m-d'), ' ', date_parse($text)['warning_count'], "\n";
}
?>
--EXPECT--
2024-07-15 0
2024-01-31 0
2024-12-31 0
2024-01-01 1
