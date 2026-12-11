--TEST--
Collator::setStrength() rejects an invalid strength
--EXTENSIONS--
intl
--FILE--
<?php
$collator = new Collator('en_US');
$collator->setStrength(Collator::SECONDARY);

try {
    $collator->setStrength(Collator::ON);
} catch (ValueError $e) {
    echo $e->getMessage(), "\n";
}
var_dump($collator->getStrength() === Collator::SECONDARY);

try {
    collator_set_strength($collator, 1000);
} catch (ValueError $e) {
    echo $e->getMessage(), "\n";
}
var_dump($collator->setStrength(Collator::PRIMARY));
?>
--EXPECT--
Collator::setStrength(): Argument #1 ($strength) must be a valid collation strength
bool(true)
collator_set_strength(): Argument #2 ($strength) must be a valid collation strength
bool(true)
